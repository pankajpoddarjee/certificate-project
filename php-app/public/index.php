<!DOCTYPE html>
<html>
<head>
    <title>Certificate App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <style>
        body { font-family: Arial; background:#f5f5f5; padding:40px; }
        .box { width:600px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        input { width:100%; padding:10px; font-size:16px; margin-bottom:15px; }
        button { padding:10px 20px; font-size:16px; cursor:pointer; background:#007bff; color:#fff; border:none; border-radius:5px; }
        button:hover { background:#005fcc; }
    </style>
</head>
<body>
<div class="box">
    <h2>Generate Certificates</h2>
    <form method="POST" action="generate-certificate.php" target="_blank">
        <input id="enrollments" name="enrollments" placeholder="Type enrollment no & press Enter...">
        <button type="submit">Generate PDF</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script>
    new Tagify(document.querySelector("#enrollments"), {
        whitelist: [],
        dropdown: { enabled: 0 },
        duplicates: false
    });
</script>
</body>
</html>
