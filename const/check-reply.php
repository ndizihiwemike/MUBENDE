<?php
if (isset($_SESSION['reply'])) {
$alert_type = $_SESSION['reply'][0][0];
$alert_msg = $_SESSION['reply'][0][1];

if ($alert_type == "danger") {
$not_icon = "error";
}else{
$not_icon = $alert_type;
}
?>

<script>
Swal.fire({
title: '<?php echo htmlspecialchars($alert_msg, ENT_QUOTES, 'UTF-8'); ?>',
icon: '<?php echo htmlspecialchars($not_icon, ENT_QUOTES, 'UTF-8'); ?>',
showDenyButton: false,
confirmButtonText: 'Okay',
})
</script>
<?php
unset($_SESSION['reply']);
}
?>
