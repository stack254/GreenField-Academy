<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'school:admin {email : Administrator email} {--name=School Administrator} {--reset-password : Reset an existing administrator password} {--generate : Save a generated password in a private local file}';

    protected $description = 'Create a school administrator or explicitly reset an existing administrator password';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));
        $validator = Validator::make(['email' => $email, 'name' => $this->option('name')], ['email' => ['required', 'email:rfc', 'max:254'], 'name' => ['required', 'string', 'max:120']]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }
        $user = User::where('email', $email)->first();
        if ($user && (! $this->option('reset-password') || ! $user->is_admin)) {
            $this->error('Account already exists. Use --reset-password only for an existing administrator.');

            return self::FAILURE;
        }
        if (! $this->option('generate') && ! $this->input->isInteractive()) {
            $this->error('Use an interactive password prompt or --generate. Passwords are not accepted as command arguments.');

            return self::FAILURE;
        }
        $password = $this->option('generate') ? Str::password(24) : $this->secret('Password (at least 14 characters)');
        if (! is_string($password) || mb_strlen($password) < 14) {
            $this->error('Use a password of at least 14 characters.');

            return self::FAILURE;
        }
        if (! $this->option('generate') && $password !== $this->secret('Confirm password')) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }
        $credentialPath = null;
        if ($this->option('generate')) {
            $credentialPath = storage_path('app/private/admin-access-'.Str::uuid().'.txt');
            $handle = fopen($credentialPath, 'x');
            if (! $handle) {
                $this->error('Could not create the private credential file.');

                return self::FAILURE;
            }
            chmod($credentialPath, 0600);
            fwrite($handle, "Email: {$email}\nPassword: {$password}\n");
            fclose($handle);
        }
        try {
            DB::transaction(function () use ($user, $email, $password): void {
                $admin = $user ?? new User;
                $admin->name = $user?->name ?? (string) $this->option('name');
                $admin->email = $email;
                $admin->password = Hash::make($password);
                $admin->is_admin = true;
                $admin->is_active = true;
                $admin->remember_token = Str::random(60);
                $admin->save();
                if ($user && config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))->where('user_id', $admin->id)->delete();
                }
            });
        } catch (\Throwable $exception) {
            if ($credentialPath) {
                unlink($credentialPath);
            }
            throw $exception;
        }
        $this->info($user ? 'Administrator password reset.' : 'Administrator created.');
        if ($credentialPath) {
            $this->line('Private credentials: '.$credentialPath);
            $this->line('Move the password into your password manager, then delete this file.');
        }

        return self::SUCCESS;
    }
}
