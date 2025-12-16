<?php 
if(isset($_POST) && !empty($_POST)) {
    include('library/phpqrcode/qrlib.php'); 
    $codesDir = "codes/"; // Directory where the QR codes are stored
    $codeFile = date('d-m-Y-h-i-s').'.png'; // QR code file format

    // QRcode function call. Generates a PNG file with the information received in the specified path.
    QRcode::png($_POST['content'], $codesDir.$codeFile, $_POST['ecc'], $_POST['size']); 

    // Returns the html tag that contains the path to the generated png file
    echo '<img class="img-thumbnail" src="'.$codesDir.$codeFile.'" />';
} else {
    header('location:./');
}
?>
