/**
 * This function captures the form fields from the HTML document,
 * then sends the information to the 'generate_qr_code' PHP script.
 * The PHP script returns the image tag that will be added to the html.
 * 
 * @returns false
 */
function generateQRCode() {
    
    const content = document.getElementById('content').value;
    const ecc = document.getElementById('ecc').value;
    const size = document.getElementById('size').value;

    // Creates the FormData object that will contain the information to be sent
    const formData = new FormData();
    formData.append("content", content);
    formData.append("ecc", ecc);
    formData.append("size", size);

    // Sends the request to the PHP script
    fetch("generate_qr_code.php", {
        method: "POST",
        body: formData // The information is sent here
    })
        .then(response => response.text())
        .then(html => {
            // The received html tag is assigned to the div containing the QR code
            document.getElementById("showQRCode").innerHTML = html;
        })
        .catch(err => console.error(err));

    return false; // Prevents the form from being sent
}