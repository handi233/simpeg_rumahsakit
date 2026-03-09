<html>
    <head>
        <title>Login | Simpeg Rumah Sakit Umum</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <link rel="stylesheet" type="text/css" href="css/style.css">
    </head>
    <body>
        
        <div id="form">
            <h1 style="color:burlywood">Simpeg Rumah Sakit Umum</h1>
        
            <form name="form" action="/login" onsubmit="return isvalid()" method="POST">
              @csrf
                 <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                  <!--Notifikasi-->
                   <div style="mt-4">
            @if(session('error'))
					<div style="color: red;">
						{{ session('error') }}
					</div>
            @endif
                </div>
                <label>Username</label>
                <input type="text"  class="form-control"   name="username" autofocus></br></br>
                <label>Password</label>
                <input type="password"  class="form-control"   name="password"></br></br>
	        <button type="submit" class="btn btn-primary">
                Masuk</button>
            </form>
        </div>
       
    </body>
</html>