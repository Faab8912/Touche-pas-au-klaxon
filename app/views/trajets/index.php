<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-3">
            <i class="fas fa-route"></i> Trajets disponibles
        </h1>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/trajets/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer un nouveau trajet
            </a>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                Connectez-vous pour créer un trajet
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php if (empty($trajets)): ?>
        <div class="col-md-12">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                Aucun trajet disponible pour le moment
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($trajets as $trajet): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-map-marker-alt text-success"></i> 
                            <?= htmlspecialchars($trajet['agence_depart']) ?>
                            <i class="fas fa-arrow-right mx-2"></i>
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            <?= htmlspecialchars($trajet['agence_arrivee']) ?>
                        </h5>
                        
                        <hr>
                        
                        <p class="mb-2">
                            <i class="fas fa-calendar"></i>
                            <strong>Départ:</strong>
                            <?= date('d/m/Y à H:i', strtotime($trajet['date_heure_depart'])) ?>
                        </p>
                        
                        <p class="mb-2">
                            <i class="fas fa-calendar-check"></i>
                            <strong>Arrivée:</strong>
                            <?= date('d/m/Y à H:i', strtotime($trajet['date_heure_arrivee'])) ?>
                        </p>
                        
                        <p class="mb-2">
                            <i class="fas fa-user"></i>
                            <strong>Conducteur:</strong>
                            <?= htmlspecialchars($trajet['employe_prenom'] . ' ' . $trajet['employe_nom']) ?>
                        </p>
                        
                        <p class="mb-3">
                            <i class="fas fa-users"></i>
                            <strong>Places disponibles:</strong>
                            <span class="badge bg-<?= $trajet['places_disponibles'] > 0 ? 'success' : 'danger' ?>">
                                <?= $trajet['places_disponibles'] ?> / <?= $trajet['places_total'] ?>
                            </span>
                        </p>
                        
                        <div class="d-grid gap-2">
                            <a href="/trajets/<?= $trajet['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Voir les détails
                            </a>
                            
                            <?php if (isset($_SESSION['user_id']) && 
                                     ($trajet['employe_id'] == $_SESSION['user_id'] || $_SESSION['role'] === 'admin')): ?>
                                <a href="/trajets/edit/<?= $trajet['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                
                                <form action="/trajets/delete/<?= $trajet['id'] ?>" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?')">
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>