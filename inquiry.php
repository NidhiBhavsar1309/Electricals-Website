<?php

/* ==========================
DATABASE CONNECTION
========================== */
$conn = mysqli_connect("", "nidhi", "34yw4enX5ACc2xA8", "nidhi");

if($conn->connect_error){
die("Connection failed: ".$conn->connect_error);
}

/* ==========================
FETCH CATEGORIES
========================== */
$productOptions = [];

$result = $conn->query("SELECT id,name FROM categories ORDER BY name ASC");

if($result && $result->num_rows > 0){
while($row = $result->fetch_assoc()){
$productOptions[$row['id']] = $row['name'];
}
}

/* ==========================
MESSAGES
========================== */
$success_msg="";
$error_msg="";
$auto_close=false;

/* ==========================
FORM SUBMIT
========================== */
if($_SERVER['REQUEST_METHOD']=="POST"){

$ip = $_SERVER['REMOTE_ADDR'];

$check = $conn->prepare("SELECT created_at FROM inquiries WHERE ip_address=? ORDER BY id DESC LIMIT 1");
$check->bind_param("s",$ip);
$check->execute();
$res = $check->get_result();

if($res->num_rows > 0){
$row = $res->fetch_assoc();
$last = strtotime($row['created_at']);


}

if(!$error_msg){

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$mobile   = trim($_POST['mobile']);
$product  = trim($_POST['product']);
$quantity = intval($_POST['quantity']);
$message  = trim($_POST['message']);

/* DATABASE INSERT */

$stmt = $conn->prepare("INSERT INTO inquiries
(name,email,mobile,product,quantity,message,ip_address)
VALUES (?,?,?,?,?,?,?)");

$stmt->bind_param("ssssiss",
$name,
$email,
$mobile,
$product,
$quantity,
$message,
$ip
);

$stmt->execute();
$stmt->close();

/* EMAIL */

$userSubject="Thank you for contacting Kabra Electricals";

$userBody="Hello $name,\n\n";
$userBody.="Thank you for contacting Kabra Electricals.\n\n";
$userBody.="Product: $product\n";
$userBody.="Quantity: $quantity\n";
$userBody.="We will contact you shortly.\n\n";
$userBody.="Regards\nKabra Electricals";

$adminSubject="New Inquiry Received";

$adminBody="New Inquiry Details\n\n";
$adminBody.="Name: $name\n";
$adminBody.="Email: $email\n";
$adminBody.="Mobile: $mobile\n";
$adminBody.="Product: $product\n";
$adminBody.="Quantity: $quantity\n";
$adminBody.="Message: $message\n";

$headers="From: Kabra Electricals <info@kabraelectricals.com>\r\n";
$headers.="Reply-To: $email\r\n";
$headers.="CC: nidhibhavsar248@gmail.com\r\n";
$headers.="BCC: tm.adplusweb@gmail.com\r\n";
$headers.="Content-Type: text/plain; charset=UTF-8\r\n";

/* USER MAIL */

if(!empty($email)){
mail($email,$userSubject,$userBody,$headers);
}

/* ADMIN MAIL */

mail("nidhibhavsar248@gmail.com",$adminSubject,$adminBody,$headers);


$auto_close=true;

}

}
?>

<style>

/* MODAL SIZE SMALL */

.modal-dialog{
max-width:450px;
}

/* FORM CONTAINER */

.inquiry-container{
background:#fff;
border-radius:12px;
box-shadow:0 8px 20px rgba(0,0,0,0.1);
padding:25px;
}

/* TITLE */

.inquiry-container h3{
text-align:center;
color:#dc0008;
margin-bottom:8px;
font-size:22px;
}

.inquiry-container p{
text-align:center;
margin-bottom:18px;
font-size:14px;
}

/* FORM GROUP */

.form-group{
margin-bottom:14px;
display:flex;
flex-direction:column;
}

.form-group label{
font-weight:600;
margin-bottom:4px;
font-size:14px;
}

.form-group input,
.form-group select,
.form-group textarea{
padding:10px;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

/* BUTTON */

.submit-btn{
background:#dc0008;
color:#fff;
padding:10px;
border:none;
border-radius:6px;
width:100%;
font-size:15px;
cursor:pointer;
}

.submit-btn:hover{
background:#2563eb;
}

/* CLOSE BUTTON */

.close-btn{
position:absolute;
right:12px;
top:12px;
z-index:10;
}

/* MODAL FIX */

.modal{
z-index:99999 !important;
}

.modal-backdrop{
z-index:99998 !important;
}

</style>

<!-- POPUP MODAL -->

<div class="modal fade" id="inquiryModal" tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">

<button type="button" class="btn-close close-btn" data-bs-dismiss="modal"></button>

<div class="modal-body">

<div class="inquiry-container">

<h3>Quick Product Inquiry</h3>
<p>Fill the form and we will contact you shortly</p>

<?php if($success_msg): ?>
<div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if($error_msg): ?>
<div class="alert alert-danger"><?php echo $error_msg; ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Your Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Mobile Number</label>
<input type="tel" name="mobile" pattern="[6-9][0-9]{9}" maxlength="10" required>
</div>

<div class="form-group">
<label>Email (optional)</label>
<input type="email" name="email">
</div>

<div class="form-group">
<label>Select Product</label>

<select name="product" required>

<option value="">Select Product</option>

<?php foreach($productOptions as $id=>$cat){ ?>

<option value="<?php echo htmlspecialchars($cat); ?>">
<?php echo htmlspecialchars($cat); ?>
</option>

<?php } ?>

</select>

</div>

<div class="form-group">
<label>Quantity</label>
<input type="number" name="quantity" min="1" required>
</div>

<div class="form-group">
<label>Message</label>
<textarea name="message"></textarea>
</div>

<button type="submit" class="submit-btn">Submit Inquiry</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php if($auto_close): ?>

<script>
document.addEventListener("DOMContentLoaded", function(){

<?php if($auto_close): ?>

var modalElement = document.getElementById('inquiryModal');

var modal = new bootstrap.Modal(modalElement);

modal.show();

setTimeout(function(){
modal.hide();
},2000);

<?php endif; ?>

});
</script>

<?php endif; ?>