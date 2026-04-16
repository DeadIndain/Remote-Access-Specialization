<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>System Status</title>
  <style>
    body { font-family: sans-serif; max-width: 760px; margin: 48px auto; padding: 0 20px; }
    form { margin-top: 20px; }
    input, button { font: inherit; padding: 10px 12px; }
    input { width: 320px; max-width: 100%; }
    pre { background: #111; color: #d7ffd7; padding: 16px; overflow: auto; margin-top: 20px; }
  </style>
</head>
<body>
  <h1>Network Diagnostic Tool</h1>
  <p>Enter a host to run a connectivity check.</p>
  <form method="post">
    <input name="ip" placeholder="8.8.8.8" autocomplete="off">
    <button type="submit">Run</button>
  </form>

  <pre>
<?php
if (isset($_POST['ip'])) {
    $ip = $_POST['ip'];
    system("ping -c 4 " . $ip);
}
?>
  </pre>
</body>
</html>