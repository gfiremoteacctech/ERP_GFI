<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', "GFI ERP")</title>
    <link rel="apple-touch-icon" href="{{ asset('Assets/image/logo_rounded.png') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/dycalendar.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/basedStayle.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/additionalStyle.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/popupStyle.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/css/responsive.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.default.min.css"
    integrity="sha512-pTaEn+6gF1IeWv3W1+7X7eM60TFu/agjgoHmYhAfLEU8Phuf6JKiiE8YmsNC0aCgQv4192s4Vai8YZ6VNM6vyQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
    />
	
	<link rel="shortcut icon" type="image/x-icon"  href="{{ URL::asset('img/favicon.png') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('Assets/css/daterangepicker.css') }}" />
    <link href="{{ asset('Assets/css/jquery-ui.min.css') }}" rel="stylesheet">
    <script type="text/javascript" src="{{ asset('Assets/javascript/jquery-3.7.0.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('Assets/javascript/jquery-ui.min.js') }}"></script>
	<script src="{{ asset('Assets/javascript/sweetalert2@11.js') }}"></script>
	<script src="{{ asset('Assets/javascript/underscore-umd-min.js') }}"></script>
    {{--  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">  --}}
    {{--  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>  --}}
</head>
<body>

    <div class="container-content">
        {{-- sidebar   --}}

      @include('layoute.sidebar')
        {{--  end sidebar  --}}
        <div class="main-content">
            {{-- navbar   --}}
           @include('layoute.navbar')
            {{-- end navbar  --}}

            {{--  content  --}}
           @yield('content')
            {{--  end content  --}}
        </div>
    </div>

    <script src="{{ asset('Assets/javascript/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script
    src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
    integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
    ></script>
	<script type="text/javascript" src="{{ asset('Assets/javascript/moment.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('Assets/javascript/daterangepicker.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('Assets/javascript/luxon.min.js') }}"></script>
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
	<script>
		var selectizeOption = {
			maxItems: 1,
			valueField: 'id',
			labelField: 'title',
			searchField: 'title',
			create: false,
			respect_word_boundaries: false,
			showEmptyOptionInDropdown: true,
			allowEmptyOption: true,
		};
	</script>
    @yield('script')
</body>
</html>
