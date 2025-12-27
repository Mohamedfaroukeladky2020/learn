
{{-- {{ $obj->name }}
@if ($obj->name=='ali')
<p>hello mohamed</p>
@else
<p>hello user</p>

@endif

{{ $obj->version }}

@forelse ($data as $d)
<p>{{ $d }}</p>

@empty
<p>لا يوجد بيانات</p>

@endforelse --}}

<h1>{{ __('msg.Welcome') }}</h1>
<h1>{{ __('msg.About') }}</h1>
