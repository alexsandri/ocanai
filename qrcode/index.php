<script src="./jquery.min.js"></script>
<script src="./instascan.min.js"></script>

<script>
/*if( screen.width <= 480 ) {
    location.href = './mobile.html';
}
else
{
	location.href = './web.html';
}*/

let scanner =new Instascan.Scanner({video:document.getElementById('preview')});
scanner.addListener('scan',function(content){
	alert(content);
});
Instascan.Camera.getCameras().then(function(cameras){
	if(cameras.leght>0){
		scanner.start(cameras[0]);
	}
	else{
		console.error('no camera');
	}
}).catch(function(e){
	console.log(e);
});	
</script>

<video id="preview" width="300" height="300"></video>
<input type="text" name="qrcode" id="qrcode">
