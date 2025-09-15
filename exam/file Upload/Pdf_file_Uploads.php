<?php
$fileName = null;
if (isset($_POST['btnSubmit'])) {
      //    print_r( $_FILES);
       $file = $_FILES['myfile'];   
       $name=$file['name'];         
       $fileTmp =$file["tmp_name"]; 
       $fileSize = $file["size"];   
       $fileType = $file["type"];   
       $folder   = "uploads/";      
       
       $allowsize= 2*1024*1024;     

       $allowedMimeType =[
        'image/jpeg',
        'image/webp',
        'image/png',
        'image/gif',
        'application/pdf',
        "application/msword"
      ];
       
       $ext = pathinfo($name, PATHINFO_EXTENSION); 
       $newName = uniqid("pic_", true) . "." . $ext;
   
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }



    if( $fileSize > $allowsize){
         die("File is too large. Max allowed: " . ($allowsize / 1024 / 1024) . " MB");
    }

    if(!in_array($fileType,  $allowedMimeType)){
        die("Invalid file type (MIME not allowed): " .$fileType);
    }


    if (move_uploaded_file($fileTmp, $folder . $name)) {
        echo " File uploaded successfully: " . $name;
    } else {
        echo "Failed to upload file.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
</head>
<body>
    <h2>Upload a File</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="myfile" >
        <button type="submit" name="btnSubmit">Upload</button>
    </form>
      

  
     <embed src="uploads/<?php echo $name ?>" type="" width="500" height="500">

</body>
</html>


