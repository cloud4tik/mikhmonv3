<?php
// Example Argon-style dashboard page for Mikhmon v3
// Save as admin/dashboard-argon.php (do NOT overwrite your current index until tested)
// Adjust include paths to match your repo. Example includes are commented.

// Typical Mikhmon setups will have a session/auth include. Uncomment and set path if needed.
// require_once __DIR__ . '/../inc/auth.php';

// Include header
include __DIR__ . '/header_argon.php';

// --- Data placeholders ---
// Replace these with your real queries / functions from Mikhmon
$totalUsers = isset($totalUsers) ? $totalUsers : 1245;
$activeSessions = isset($activeSessions) ? $activeSessions : 87;
$todayTraffic = isset($todayTraffic) ? $todayTraffic : '12.4 GB';
$errorsToday = isset($errorsToday) ? $errorsToday : 3;
?>
  <div class="container-fluid">
    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <div class="card-argon">
          <div class="kpi">
            <div>
              <div class="num"><?php echo htmlspecialchars($totalUsers); ?></div>
              <div class="label">Total Users</div>
            </div>
            <div style="margin-left:auto"><i class="fa-solid fa-users" style="font-size:22px;color:var(--primary)"></i></div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-argon">
          <div class="kpi">
            <div>
              <div class="num"><?php echo htmlspecialchars($activeSessions); ?></div>
              <div class="label">Active Sessions</div>
            </div>
            <div style="margin-left:auto"><i class="fa-solid fa-wifi" style="font-size:22px;color:#06b6d4"></i></div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-argon">
          <div class="kpi">
            <div>
              <div class="num"><?php echo htmlspecialchars($todayTraffic); ?></div>
              <div class="label">Traffic Today</div>
            </div>
            <div style="margin-left:auto"><i class="fa-solid fa-database" style="font-size:22px;color:#10b981"></i></div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-argon">
          <div class="kpi">
            <div>
              <div class="num"><?php echo htmlspecialchars($errorsToday); ?></div>
              <div class="label">Errors Today</div>
            </div>
            <div style="margin-left:auto"><i class="fa-solid fa-triangle-exclamation" style="font-size:22px;color:var(--danger)"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Example table (replace with real data) -->
    <div class="card-argon mb-3">
      <h5 style="margin-top:0">Connected Users</h5>
      <div class="table-responsive">
        <table class="table-argon" style="width:100%">
          <thead>
            <tr>
              <th>User</th>
              <th>IP</th>
              <th>Session Time</th>
              <th>Rate</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>user01</td>
              <td>10.0.0.12</td>
              <td>00:12:34</td>
              <td>1 Mbps</td>
            </tr>
            <tr>
              <td>guest23</td>
              <td>10.0.0.15</td>
              <td>00:05:12</td>
              <td>512 Kbps</td>
            </tr>
            <!-- Replace rows with your query output -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

<?php
// Include footer
include __DIR__ . '/footer_argon.php';
