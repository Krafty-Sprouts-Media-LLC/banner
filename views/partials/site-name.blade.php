{{-- The site's logo or its name, as a link home. --n is the name's length, which sizes it to stay on one line. --}}
<a href="{{ $language->home }}" style="--n:{{ max(6, mb_strlen($site->name)) }}">@if ($site->logo !== null)<x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" />@else{{ $site->name }}@endif</a>
