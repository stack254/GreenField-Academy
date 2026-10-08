@if(session('status'))<div class="notice success" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="notice error" role="alert" tabindex="-1" data-error-summary><strong>Please check the following:</strong><ul>@foreach($errors->messages() as $field=>$messages)<li><a href="#{{ $field }}">{{ $messages[0] }}</a></li>@endforeach</ul></div>@endif
