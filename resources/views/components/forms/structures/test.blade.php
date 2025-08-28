
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket Support UI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .badge-status { font-size: 0.8rem; }
    .sidebar-card { background: white; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; }
    .tab-content { border-top: none; border: 1px solid #dee2e6; border-radius: 0 0 0.5rem 0.5rem; }
  </style>
</head>
<body>
<div class="container-fluid p-6">
  <div class="row">
    <!-- Left panel -->
    <div class="col-md-8">
      <h3>🎫 Slow computer performance <span class="badge bg-primary badge-status">Open</span></h3>
      <p><strong>Aiden Ford</strong> | Cyber Security Team Lead</p>
      <div class="card p-3 mb-4">
        <div class="d-flex align-items-center mb-2">
          <img src="https://via.placeholder.com/40" class="rounded-circle me-2" width="40" alt="avatar">
          <div>
            <strong>Matt Davis</strong> | IT Team<br>
            <small class="text-muted">41 minutes ago</small>
          </div>
        </div>
        <textarea class="form-control" placeholder="Type your message..." rows="4"></textarea>
        <div class="mt-2 d-flex justify-content-between">
          <button class="btn btn-light btn-sm">Select quick reply</button>
          <button class="btn btn-primary btn-sm">Create KB</button>
        </div>
      </div>

      <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#conversation">Conversation</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#activity">Activity</a></li>
      </ul>
      <div class="tab-content p-3 bg-white">
        <div class="tab-pane fade show active" id="conversation">User explained that their computer is slow and frustrating to work with. Requesting assistance.</div>
        <div class="tab-pane fade" id="activity">Ticket opened 41 minutes ago by Aiden Ford.</div>
      </div>
    </div>

    <!-- Right panel -->
    <div class="col-md-4">
      <div class="sidebar-card">
        <h5><i class="bi bi-clock"></i> Time tracking</h5>
        <p class="display-6">00:00:00</p>
        <button class="btn btn-outline-secondary btn-sm">+ Manual entry</button>
      </div>

      <div class="sidebar-card">
        <h5><i class="bi bi-person-circle"></i> Requester Info</h5>
        <p><strong>Name:</strong> Aiden Ford</p>
        <p><strong>Job:</strong> Cyber Security Lead</p>
        <p><strong>Email:</strong> AidenF@unfifity.com</p>
        <p><strong>Phone:</strong> (987) 654-3210</p>
        <p><strong>Device:</strong> Aiden's PC</p>
        <button class="btn btn-outline-primary w-100">🔧 Connect</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
