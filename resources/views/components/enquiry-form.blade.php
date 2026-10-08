@props(['school'])
@if(config('school.enquiries_enabled') && (!app()->isProduction() || !config('school.demo')))
<form action="{{ route('enquiries.store') }}" method="post" class="form-panel" id="enquire">
@csrf
<h2>Tell us how we can help.</h2><p>We’ll use your details to follow up on your enquiry. Fields marked * are required.</p>
<x-feedback />
<div class="form-grid">
<x-field name="guardian_name" label="Parent / guardian name" autocomplete="name" maxlength="120" required />
<x-field name="email" label="Email address" type="email" autocomplete="email" maxlength="254" required />
<x-field name="phone" label="Phone number" type="tel" autocomplete="tel" placeholder="e.g. +254 712 345 678" maxlength="26" required />
<div class="field"><label for="grade">Entry grade *</label><select id="grade" name="grade" required><option value="">Select a grade</option>@foreach(config('school.grades') as $grade)@if(in_array($grade,$school['enabled_grades'],true))<option @selected(old('grade',request('grade'))===$grade)>{{ $grade }}</option>@endif @endforeach</select>@error('grade')<p class="field-error">{{ $message }}</p>@enderror</div>
<div class="field"><label for="entry_year">Entry year *</label><select id="entry_year" name="entry_year" required>@for($year=now()->year;$year<=now()->year+2;$year++)<option value="{{ $year }}" @selected((int)old('entry_year',now()->year+1)===$year)>{{ $year }}</option>@endfor</select></div>
<div class="field"><label for="term">Entry term *</label><select id="term" name="term" required>@foreach([1,2,3] as $term)<option value="{{ $term }}" @selected((int)old('term',1)===$term)>Term {{ $term }}</option>@endforeach</select></div>
</div>
<div class="field"><label for="message">Your questions <span class="optional">(optional)</span></label><textarea id="message" name="message" rows="4" maxlength="2000" aria-describedby="message-help">{{ old('message') }}</textarea><p id="message-help" class="help">Please do not include ID numbers, medical details or other sensitive information.</p></div>
<div class="honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<label class="checkbox-row"><input type="checkbox" id="consent" name="consent" value="1" @checked(old('consent')) required><span>I am a parent or guardian and agree to the use of these details to respond to this enquiry, as explained in the <a href="{{ route('page','privacy') }}">privacy notice</a>. *</span></label>
<button class="button" type="submit">Send enquiry</button><p class="help">An enquiry does not reserve a place or confirm admission.</p>
</form>
@else<div class="form-panel" id="enquire"><h2>Online enquiries are currently closed.</h2><p>Please use the school’s published contact details to discuss admissions.</p></div>@endif
