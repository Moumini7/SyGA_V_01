<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Cards</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-custom {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      transition: 0.3s ease-in-out;
    }

    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .card-footer {
      border-top: none;
      font-size: 0.875rem;
      color: #fff;
      font-weight: 500;
    }

    .icon-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row g-4">
    <!-- Earnings -->
    <div class="col-md-3">
      <div class="card card-custom">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="text-warning fw-bold mb-0">$30200</h5>
            <small class="text-dark">All Earnings</small>
          </div>
          <div class="icon-circle bg-warning bg-opacity-10 text-warning">
            <i class="bi bi-coin"></i>
          </div>
        </div>
        <div class="card-footer bg-warning d-flex justify-content-between align-items-center">
          <span>10% changes on profit</span>
          <i class="bi bi-graph-up"></i>
        </div>
      </div>
    </div>

    <!-- Tasks -->
    <div class="col-md-3">
      <div class="card card-custom">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="text-danger fw-bold mb-0">145</h5>
            <small class="text-dark">Task</small>
          </div>
          <div class="icon-circle bg-danger bg-opacity-10 text-danger">
            <i class="bi bi-calendar-event"></i>
          </div>
        </div>
        <div class="card-footer bg-danger d-flex justify-content-between align-items-center">
          <span>28% task performance</span>
          <i class="bi bi-graph-down"></i>
        </div>
      </div>
    </div>

    <!-- Page Views -->
    <div class="col-md-3">
      <div class="card card-custom">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="text-success fw-bold mb-0">290+</h5>
            <small class="text-dark">Page Views</small>
          </div>
          <div class="icon-circle bg-success bg-opacity-10 text-success">
            <i class="bi bi-file-earmark-text"></i>
          </div>
        </div>
        <div class="card-footer bg-success d-flex justify-content-between align-items-center">
          <span>10k daily views</span>
          <i class="bi bi-graph-up"></i>
        </div>
      </div>
    </div>

    <!-- Downloads -->
    <div class="col-md-3">
      <div class="card card-custom">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="text-primary fw-bold mb-0">500</h5>
            <small class="text-dark">Downloads</small>
          </div>
          <div class="icon-circle bg-primary bg-opacity-10 text-primary">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
        </div>
        <div class="card-footer bg-primary d-flex justify-content-between align-items-center">
          <span>1k download in App store</span>
          <i class="bi bi-graph-up"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>


<!-- Inclure Bootstrap Icons si ce n’est pas déjà fait -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="container py-4">
    <div class="row g-3">
        <!-- Carte 1 - New Order -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-25 text-primary rounded p-3 me-3">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">1020</h4>
                        <small class="text-muted">New Order</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 2 - Visitors -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-25 text-warning rounded p-3 me-3">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">2834</h4>
                        <small class="text-muted">Visitors</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 3 - Total Sales -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-danger bg-opacity-25 text-danger rounded p-3 me-3">
                        <i class="bi bi-currency-dollar fs-2"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">$2543</h4>
                        <small class="text-muted">Total Sales</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>