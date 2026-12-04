<?php
declare(strict_types=1);
if (getenv('VERCEL')) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store');
}
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../models/Tienda.php';
require_once __DIR__.'/../models/Titulo.php';
function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url(string $path=''):string {
    if(getenv('VERCEL')) return '/'.ltrim($path,'/');
    $root=str_replace(chr(92),'/',dirname($_SERVER['SCRIPT_NAME']));
    if(str_contains($root,'/views/'))$root=explode('/views/',$root)[0];
    return rtrim($root,'/').'/'.ltrim($path,'/');
}
// Signed stateless token and same-site cookie work across serverless instances.
$key=getenv('APP_KEY') ?: (getenv('DB_PASSWORD') ?: '');
if($key===''){session_start();}
function csrf():string {
    global $key;
    if($key==='')return $_SESSION['csrf']??=bin2hex(random_bytes(32));
    static $token;
    if($token)return $token;
    $cookie=(string)($_COOKIE['bm_csrf']??'');
    if(!preg_match('/^[a-f0-9]{64}$/D',$cookie)){
        $cookie=bin2hex(random_bytes(32));
        setcookie('bm_csrf',$cookie,['path'=>'/','secure'=>!empty($_SERVER['HTTPS'])||!!getenv('VERCEL'),'httponly'=>true,'samesite'=>'Strict']);
    }
    return $token=hash_hmac('sha256',$cookie,$key);
}
function verify():void{if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Solicitud no válida');}}
function redirect(string $path):never{header('Location: '.$path,true,303);exit;}
try{$db=(new Database())->connect();}catch(Throwable $ex){error_log('BookManager DB error: '.get_class($ex).' '.$ex->getCode());http_response_code(503);exit('No se pudo conectar con MySQL. Verifica las variables de entorno, TLS y las reglas de acceso de TiDB.');}
