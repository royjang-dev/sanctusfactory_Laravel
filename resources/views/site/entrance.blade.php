{{-- Port of the old root index.php (entrance gateway). --}}
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" href="/css/entrance.css?ver=20230419002">
		<title>Sanctusfactory</title>
	</head>
	<body>
		<div id="mainWrap">
			<div class="loginArea">
				<div class="entrance_middle">
					<div class="loginBox loginBox1" @unless ($mobile) onmouseover="zoomIn(this);" onmouseout="zoomOut(this);" @endunless>
						<h2><strong>Homepage</strong> </h2>
						<h1><img src="/data/logo/202212151811424888.png" style="width:80%;margin-top:1rem;"></h1>
						<button onclick="location.href='{{ route('home') }}';">Click</button>
					</div>
					<div class="loginBox" @unless ($mobile) onmouseover="zoomIn(this);" onmouseout="zoomOut(this);" @endunless>
						<h2><strong>CAUSALSENSE</strong></h2>
						<h1><img src="/data/logo/san.png" style="width:80%;margin-top:1rem;"></h1>
						<button onclick="alert('Coming Soon!');">Click</button>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>
<script>
  function zoomIn(event) { event.style.transform = "scale(1.2)"; event.style.zIndex = 1; event.style.transition = "all 0.5s"; }
  function zoomOut(event) { event.style.transform = "scale(1)"; event.style.zIndex = 0; event.style.transition = "all 0.5s"; }
</script>
