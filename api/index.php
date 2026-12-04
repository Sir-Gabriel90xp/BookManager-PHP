<?php
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
if($path==='/'||$path==='/index.php'||$path==='/api/index.php'){require __DIR__.'/../index.php';exit;}
if(preg_match('~^/views/(tiendas|titulos)/(index|crear|editar|eliminar)\.php$~D',$path,$m)){require __DIR__.'/../views/'.$m[1].'/'.$m[2].'.php';exit;}
http_response_code(404);echo 'Página no encontrada';
