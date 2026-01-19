@extends('layouts.app')

@section('content')
<h3>Logs del sistema</h3>

<pre class="bg-dark text-light p-3" style="height:400px; overflow:auto;">
{{ $logs }}
</pre>
@endsection
