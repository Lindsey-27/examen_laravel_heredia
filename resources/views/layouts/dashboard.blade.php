<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title')</title>
	<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

	<div class="sidebar">
		{{-- menu commun --}}
	</div>

	<div class="content">
		@yield('content')
	</div>

</body>
</html>