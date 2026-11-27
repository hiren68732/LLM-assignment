<?php
require_once __DIR__.'/includes/db.php';$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$consent=isset($_POST['consent']);$files=$_FILES['photos']??null;
 if($name==='')$error='Please enter your name.';
 elseif(!$consent)$error='Please confirm consent before uploading.';
 elseif(!$files||!isset($files['name'])||count(array_filter($files['name']))===0)$error='Choose at least one photo.';
 else{
  $visitorId=null;$q=$pdo->prepare('SELECT id FROM visitors WHERE name=? ORDER BY id DESC LIMIT 1');$q->execute([$name]);$visitorId=$q->fetchColumn();
  if(!$visitorId){$q=$pdo->prepare('INSERT INTO visitors(name) VALUES(?)');$q->execute([$name]);$visitorId=$pdo->lastInsertId();}
  $dir=__DIR__.'/uploads';if(!is_dir($dir))mkdir($dir,0755,true);
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];$finfo=new finfo(FILEINFO_MIME_TYPE);$added=0;
  foreach($files['tmp_name'] as $i=>$tmp){
   if($files['error'][$i]!==UPLOAD_ERR_OK||!is_uploaded_file($tmp))continue;
   if($files['size'][$i]>5*1024*1024)continue;
   $mime=$finfo->file($tmp);if(!isset($allowed[$mime])||getimagesize($tmp)===false)continue;
   $filename=bin2hex(random_bytes(16)).'.'.$allowed[$mime];
   if(move_uploaded_file($tmp,$dir.'/'.$filename)){
    $s=$pdo->prepare('INSERT INTO photos(visitor_id,filename,original_name,consented) VALUES(?,?,?,1)');
    $s->execute([$visitorId,$filename,basename($files['name'][$i])]);$added++;
   }
  }
  if($added){$success="$added photo(s) added. Your photos are now queued for the slideshow."; }else $error='No valid photos were uploaded. Use JPG, PNG or WEBP files up to 5 MB each.';
 }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Welcome Wall</title><link rel="stylesheet" href="assets/style.css"></head><body><header><h1>Welcome Wall</h1><nav><a href="index.php">Upload photos</a><a href="slideshow.php">Open TV slideshow</a><a href="admin/login.php">Admin</a></nav></header><main><section class="hero"><h2>Share a moment. Be part of the wall.</h2><p>Visitors can add photos to the shared display. Returning visitors can use the same name to add photos to their existing visitor profile.</p></section><div class="grid"><section class="card"><h3>Visitor photo upload</h3><p class="muted">Upload JPG, PNG or WEBP images. Maximum 5 MB per photo.</p><?php if($success):?><div class="notice"><?=htmlspecialchars($success)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data"><label>Your name</label><input name="name" maxlength="100" required placeholder="Enter your name"><label>Select photos</label><input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required><label style="font-weight:400"><input type="checkbox" name="consent" required> I confirm that I have permission to display these photos publicly on the visitor screen.</label><div class="actions"><button>Upload photos</button></div></form></section><section class="card"><h3>Before you upload</h3><p>• Only upload photos you own or have permission to share.</p><p>• Your name is used to find your previous visitor profile.</p><p>• Uploads are checked for image type and file size.</p><p>• Photos enter a shared public slideshow after upload.</p><p class="muted">For a real public venue, provide a clear photo-removal contact and obtain consent from everyone pictured.</p></section></div></main><div class="footer">Welcome Wall · Shared visitor slideshow</div></body></html>