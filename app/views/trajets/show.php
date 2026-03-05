<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">
                    <i class="fas fa-route"></i> Détails du trajet
                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h4 class="text-center">
                            <i class="fas fa-map-marker-alt text-success"></i> 
                            <strong><?= htmlspecialchars($trajet['agence_depart']) ?></strong>
                            <i class="fas fa-arrow-right mx-3"></i>
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            <strong><?= htmlspecialchars($trajet['agence_arrivee']) ?></strong>
                        </h4>
                    </div>
                </div>
                
                <hr>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-calendar text-primary"></i> Départ
                                </h5>
                                <p class="mb-1">
                                    <strong>Date:</strong> 
                                    <?= date('d/m/Y', strtotime($trajet['date_heure_depart'])) ?>
                                </p>
                                <p class="mb-0">
                                    <strong>Heure:</strong> 
                                    <?= date('H:i', strtotime($trajet['date_heure_depart'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-calendar-check text-success"></i> Arrivée
                                </h5>
                                <p class="mb-1">
                                    <strong>Date:</strong> 
                                    <?= date('d/m/Y', strtotime($trajet['date_heure_arrivee'])) ?>
                                </p>
                                <p class="mb-0">
                                    <strong>Heure:</strong> 
                                    <?= date('H:i', strtotime($trajet['date_heure_arrivee'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-user text-primary"></i> Conducteur
                                </h5>
                                <p class="mb-1">
                                    <strong>Nom:</strong> 
                                    <?= htmlspecialchars($trajet['employe_prenom'] . ' ' . $trajet['employe_nom']) ?>
                                </p>
                                <p class="mb-1">
                                    <strong>Email:</strong> 
                                    <a href="mailto:<?= htmlspecialchars($trajet['employe_email']) ?>">
                                        <?= htmlspecialchars($trajet['employe_email']) ?>
                                    </a>
                                </p>
                                <p class="mb-0">
                                    <strong>Téléphone:</strong> 
                                    <a href="tel:<?= htmlspecialchars($trajet['employe_telephone']) ?>">
                                        <?= htmlspecialchars($trajet['employe_telephone']) ?>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card <?= $trajet['places_disponibles'] > 0 ? 'bg-success' : 'bg-danger' ?> text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">
                                    <i class="fas fa-users"></i> Places disponibles
                                </h5>
                                <h2 class="mb-0">
                                    <?= $trajet['places_disponibles'] ?> / <?= $trajet['places_total'] ?>
                                </h2>
                                <?php if ($trajet['places_disponibles'] == 0): ?>
                                    <p class="mb-0 mt-2">
                                        <i class="fas fa-times-circle"></i> Complet
                                    </p>
                                <?php else: ?>
                                    <p class="mb-0 mt-2">
                                        <i class="fas fa-check-circle"></i> 
                                        <?= $trajet['places_disponibles'] ?> place<?= $trajet['places_disponibles'] > 1 ? 's' : '' ?> restante<?= $trajet['places_disponibles'] > 1 ? 's' : '' ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                    <a href="/" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    
                    <?php if (isset($_SESSION['user_id']) && 
                             ($trajet['employe_id'] == $_SESSION['user_id'] || $_SESSION['role'] === 'admin')): ?>
                        <div>
                            <a href="/trajets/edit/<?= $trajet['id'] ?>" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            
                            <form action="/trajets/delete/<?= $trajet['id'] ?>" method="POST" style="display: inline-block;"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?')">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>