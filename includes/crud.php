<?php
require __DIR__.'/bootstrap.php';
$isBook=$module==='titulos'; $model=$isBook?new Titulo($db):new Tienda($db); $fields=$model::FIELDS; $key=array_key_first($fields); $noun=$isBook?'título':'tienda'; $pageTitle=$isBook?'Títulos':'Tiendas'; $id=(string)($_GET['id']??''); $data=[]; $errors=[]; $publishers=$isBook?$model->publishers():[];
$base=url('views/'.$module.'/');
if(in_array($action,['editar','eliminar'],true)){ $data=$model->getById($id); if(!$data){http_response_code(404);exit('Registro no encontrado');} }
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify();
 if($action==='eliminar'){try{$model->delete($id);redirect($base.'index.php?saved=1');}catch(PDOException $ex){$errors[]='No se pudo eliminar el registro.';}}
 elseif(in_array($action,['crear','editar'],true)){
  foreach($fields as $f=>[$label,$max]){
   $v=trim((string)($_POST[$f]??'')); if($f===$key&&$action==='editar')$v=$id;
   if(in_array($f,['precio','avance','total_ventas'],true)){if($v==='')$v=null;elseif(!is_numeric($v)||!is_finite((float)$v)||(float)$v<0||($f==='total_ventas'&&(!ctype_digit($v)||(float)$v>2147483647)))$errors[]="$label debe ser un número no negativo válido.";}
   else {if($v===''&&$f!=='notas')$errors[]="$label es obligatorio."; if($max!==null && mb_strlen($v)>$max)$errors[]="$label supera $max caracteres.";}
   if($f==='id_pub'&&!in_array($v,array_column($publishers,'id_pub'),true))$errors[]='Selecciona una editorial válida.';
   if($f==='contrato'&&!in_array($v,['0','1'],true))$errors[]='Contrato inválido.';
   if($f==='fecha_pub'){ $v=str_replace('T',' ',$v); if(strlen($v)===16)$v.=':00'; $dt=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$v); if(!$dt||$dt->format('Y-m-d H:i:s')!==$v)$errors[]='Fecha inválida.'; }
   $data[$f]=$v;
  }
  if(!$errors){try{if($action==='crear')$model->create($data);else $model->update($id,$data);redirect($base.'index.php?saved=1');}catch(PDOException $ex){$errors[]='No se pudo guardar. Verifica que el código no esté duplicado y los datos sean válidos.';}}
 }
}
if($action!=='index')$token=csrf();
require __DIR__.'/header.php';
?>
<div class="eyebrow">CATÁLOGO / <?=e(strtoupper($module))?></div><div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><h1><?=e($action==='index'?$pageTitle:ucfirst($action).' '.$noun)?></h1><p class="muted mb-0">Gestiona los registros de tu biblioteca.</p></div><?php if($action==='index'): ?><a class="btn btn-primary" href="<?=e($base.'crear.php')?>"><i class="bi bi-plus-lg"></i> Nuevo <?=e($noun)?></a><?php else: ?><a class="btn btn-outline-secondary" href="<?=e($base.'index.php')?>">Volver al listado</a><?php endif;?></div>
<?php foreach($errors as $error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endforeach;?>
<?php if($action==='index'): $rows=$model->getAll(); $shown=$isBook?['id_titulo','titulo','tipo','nombre_pub','precio','total_ventas']:['id_tienda','nombre_tienda','ciudad','estado','pais','terminos']; ?>
<div class="panel"><div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3"><strong><?=count($rows)?> registros</strong><input class="form-control search" id="search" placeholder="Buscar en el catálogo…" aria-label="Buscar"></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><?php foreach($shown as $f):?><th><?=e($fields[$f][0]??'Editorial')?></th><?php endforeach;?><th>Acciones</th></tr></thead><tbody id="records"><?php foreach($rows as $r): ?><tr><?php foreach($shown as $f):?><td><?=e($r[$f]===null?'—':$r[$f])?></td><?php endforeach;?><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" aria-label="Editar" href="<?=e($base.'editar.php?id='.urlencode($r[$key]))?>"><i class="bi bi-pencil"></i></a> <a class="btn btn-sm btn-outline-danger" aria-label="Eliminar" href="<?=e($base.'eliminar.php?id='.urlencode($r[$key]))?>"><i class="bi bi-trash"></i></a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php elseif($action==='eliminar'): ?><div class="panel p-4"><h2>¿Eliminar este registro?</h2><p><?=e($data[$isBook?'titulo':'nombre_tienda'])?> · <?=e($id)?></p><p>Esta acción no se puede deshacer.</p><form method="post"><input type="hidden" name="csrf" value="<?=e($token)?>"><button class="btn btn-danger">Confirmar eliminación</button> <a href="<?=e($base.'index.php')?>" class="btn btn-light">Cancelar</a></form></div>
<?php else: ?><form method="post" class="panel p-4"><input type="hidden" name="csrf" value="<?=e($token)?>"><div class="row g-4"><?php foreach($fields as $f=>[$label,$max]): $v=$data[$f]??'';?><div class="<?= $f==='notas'?'col-12':'col-md-6' ?>"><label class="form-label" for="<?=e($f)?>"><?=e($label)?></label><?php if($f==='id_pub'||$f==='contrato'):?><select class="form-select" name="<?=e($f)?>" id="<?=e($f)?>" required><option value="">Selecciona</option><?php foreach($f==='id_pub'?array_column($publishers,'nombre_pub','id_pub'):['0'=>'No','1'=>'Sí'] as $k=>$name):?><option value="<?=e($k)?>" <?= (string)$k===(string)$v?'selected':'' ?>><?=e($name)?></option><?php endforeach;?></select><?php elseif($f==='notas'):?><textarea class="form-control" name="notas" id="notas" maxlength="255" rows="3"><?=e($v)?></textarea><?php else: $numeric=in_array($f,['precio','avance','total_ventas'],true);?><input class="form-control" id="<?=e($f)?>" name="<?=e($f)?>" type="<?=$numeric?'number':($f==='fecha_pub'?'datetime-local':'text')?>" value="<?=e($f==='fecha_pub'?str_replace(' ','T',(string)$v):$v)?>" <?=$max?'maxlength="'.$max.'"':''?> <?=$numeric?'min="0" step="'.($f==='total_ventas'?'1':'any').'"':'required'?> <?=$f==='fecha_pub'?'step="1"':''?> <?=$action==='editar'&&$f===$key?'readonly':''?>><?php endif;?></div><?php endforeach;?></div><div class="mt-4 pt-3 border-top"><button class="btn btn-primary">Guardar registro</button> <a class="btn btn-light" href="<?=e($base.'index.php')?>">Cancelar</a></div></form><?php endif;?>
<?php require __DIR__.'/footer.php'; ?>
