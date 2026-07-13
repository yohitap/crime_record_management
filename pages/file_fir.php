<?php
session_start();

require_once __DIR__ . '/../config/functions.php';

requireCivilian();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File FIR</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h1>File New Complaint</h1>

<p>“Justice begins with reporting the truth.”</p>

<?php if($flash){ ?>
<div class="alert">
<?php echo htmlspecialchars($flash['message']); ?>
</div>
<?php } ?>

<form action="../actions/file_action.php" method="POST">

<div class="form-group">
<label>Type of Crime</label>
<select name="crime_type" required>
<option value="">Select Crime</option>
<option>Theft</option>
<option>Robbery</option>
<option>Fraud</option>
<option>Cyber Crime</option>
<option>Assault</option>
<option>Murder</option>
<option>Others</option>
</select>
</div>

<div class="form-group">
<label>Description</label>
<textarea
name="description"
rows="5"
required
placeholder="Describe the incident..."></textarea>
</div>

<div class="form-group">
<label>Evidence Type</label>
<input
type="text"
name="evidence_type"
placeholder="Example: CCTV, Photo, Document">
</div>

<div class="form-group">
<label>Evidence Description</label>
<textarea
name="evidence_description"
rows="4"
placeholder="Describe the evidence"></textarea>
</div>

<div class="form-group">
<label>Found At</label>
<input
type="text"
name="found_at"
placeholder="Where was the evidence found?">
</div>

<div class="form-group">
<label>Storage Path</label>
<input
type="text"
name="storage_path"
placeholder="Example: uploads/photo1.jpg">
</div>

<br>

<button class="btn btn-primary" type="submit">
Submit FIR
</button>

<a class="btn" href="civilian_dashboard.php">
Cancel
</a>

</form>

</div>

</body>
</html>
