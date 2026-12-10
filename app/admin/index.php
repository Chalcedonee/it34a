<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../functions/csv.php';

requireRole('admin');

$section = $_GET['section'] ?? 'activity_logs';
$action = $_GET['action'] ?? '';

logActivity(
  $pdo,
  $_SESSION['user_id'],
  $_SESSION['user_email'],
  'login',
  'success'
);

#Query #3 Get All Activity Logs
$stmt = $pdo->query("
    SELECT * 
    FROM activity_logs
    ORDER BY activity_log_created_at DESC
");

$activityLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($action == 'export') {
  if ($section == 'activity-logs') {

    $stmt = $pdo->query("
    SELECT 
      activity_log_id,
      user_id,
      user_email,
      activity_log_action,
      activity_log_status,
      activity_log_ip_address,
      activity_log_user_agent,
      activity_log_created_at
    FROM activity_logs
    ORDER BY activity_log_created_at DESC
");

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    logActivity(
      $pdo,
      $_SESSION['user_id'],
      $_SESSION['user_email'],
      'export_activity_logs',
      'success'
    );

    exportCsv(
      'activity_logs',
      [
        'Record ID',
        'User ID',
        'User Email',
        'Action',
        'Status',
        'IP Address',
        'User Agent',
        'Date & Time'
      ],
      $rows
    );
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
</head>

<body>

  <h1>Welcome Admin</h1>

  <a href="../../auth/signout.php">Sign Out</a>

  <h4>Activity Logs</h4>

  <a href="index.php?section=activity-logs&amp;action=export">Export Activity Logs - CSV</a>

  <table border="1">
    <thead>
      <tr>
        <th>Record ID</th>
        <th>User ID</th>
        <th>User Email</th>
        <th>Action</th>
        <th>Status</th>
        <th>IP Address</th>
        <th>User Agent</th>
        <th>Date & Time</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($activityLogs as $activity): ?>

        <tr>
          <td><?= htmlspecialchars(
                $activity['activity_log_id']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['user_id']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['user_email']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['activity_log_action']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['activity_log_status']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['activity_log_ip_address']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['activity_log_user_agent']
              ) ?>
          </td>
          <td><?= htmlspecialchars(
                $activity['activity_log_created_at']
              ) ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>

</body>

</html>