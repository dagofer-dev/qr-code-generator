<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap-theme.min.css">
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

        <title>QR code generator</title>
        <link rel="icon" type="image/svg" href="icon.svg">
        <link rel="stylesheet" href="css/style.css">
        <script src="script/generate_qr_code.js"></script>
    </head>

    <body class="">
        <div class="container" style="min-height:500px;">
            <div class="container">     
                <div class="row">
                    <h2>QR code generator</h2>
                </div>
                
                <div class="col-md-3">
                    <form class="form-horizontal" method="post" id="codeForm" onsubmit="return generateQRCode();">
                        <div class="form-group">
                            <label class="control-label">Information to code: </label>
                            <input class="form-control col-xs-1" id="content" type="text" required="required">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Error correction level (ECC): </label>
                            <select class="form-control col-xs-10" id="ecc">
                                <option value="H">High (until 30%) - Recommended</option>
                                <option value="Q">Quartile (until 25%)</option>
                                <option value="M">Medium (until 15%)</option>
                                <option value="L">Low (until 7%)</option>                         
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="control-label">QR size: </label>
                            <input type="number" min="1" max="10" step="1" class="form-control col-xs-10" id="size" value="5">
                        </div>
                        <div class="form-group">
                            <label class="control-label"></label>
                            <input type="submit" name="submit" id="submit" class="btn btn-success" value="Generate QR code">
                        </div>
                    </form>
                </div>
                
                <div class="col-md-6">
                    <div class="showQRCode" id="showQRCode"></div>
                </div>
            </div>
        </div>
        </div>  
        </div>
    </body>
</html>
