<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">
                    <i class="fas fa-edit"></i> Modifier le trajet
                </h3>
            </div>
            <div class="card-body">
                <form action="/trajets/update/<?= $trajet['id'] ?>" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="agence_depart_id" class="form-label">
                                <i class="fas fa-map-marker-alt text-success"></i> 
                                Agence de départ *
                            </label>
                            <select 
                                class="form-select" 
                                id="agence_depart_id" 
                                name="agence_depart_id" 
                                required
                            >
                                <?php foreach ($agences as $agence): ?>
                                    <option 
                                        value="<?= $agence['id'] ?>"
                                        <?= $agence['id'] == $trajet['agence_depart_id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($agence['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="agence_arrivee_id" class="form-label">
                                <i class="fas fa-map-marker-alt text-danger"></i> 
                                Agence d'arrivée *
                            </label>
                            <select 
                                class="form-select" 
                                id="agence_arrivee_id" 
                                name="agence_arrivee_id" 
                                required
                            >
                                <?php foreach ($agences as $agence): ?>
                                    <option 
                                        value="<?= $agence['id'] ?>"
                                        <?= $agence['id'] == $trajet['agence_arrivee_id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($agence['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date_heure_depart" class="form-label">
                                <i class="fas fa-calendar"></i> 
                                Date et heure de départ *
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control" 
                                id="date_heure_depart" 
                                name="date_heure_depart" 
                                value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_heure_depart'])) ?>"
                                required
                            >
                        </div>
                        
                        <div class="col-md-6">
                            <label for="date_heure_arrivee" class="form-label">
                                <i class="fas fa-calendar-check"></i> 
                                Date et heure d'arrivée *
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control" 
                                id="date_heure_arrivee" 
                                name="date_heure_arrivee" 
                                value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_heure_arrivee'])) ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="places_total" class="form-label">
                                <i class="fas fa-users"></i> 
                                Nombre de places total *
                            </label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="places_total" 
                                name="places_total" 
                                min="1" 
                                max="8" 
                                value="<?= $trajet['places_total'] ?>"
                                required
                            >
                        </div>
                        
                        <div class="col-md-6">
                            <label for="places_disponibles" class="form-label">
                                <i class="fas fa-user-check"></i> 
                                Places disponibles *
                            </label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="places_disponibles" 
                                name="places_disponibles" 
                                min="0" 
                                max="<?= $trajet['places_total'] ?>" 
                                value="<?= $trajet['places_disponibles'] ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/trajets/<?= $trajet['id'] ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validation côté client
document.querySelector('form').addEventListener('submit', function(e) {
    const depart = document.getElementById('agence_depart_id').value;
    const arrivee = document.getElementById('agence_arrivee_id').value;
    
    if (depart === arrivee) {
        e.preventDefault();
        alert('Les agences de départ et d\'arrivée doivent être différentes!');
        return false;
    }
    
    const dateDepart = new Date(document.getElementById('date_heure_depart').value);
    const dateArrivee = new Date(document.getElementById('date_heure_arrivee').value);
    
    if (dateArrivee <= dateDepart) {
        e.preventDefault();
        alert('La date d\'arrivée doit être après la date de départ!');
        return false;
    }
    
    const placesTotal = parseInt(document.getElementById('places_total').value);
    const placesDispo = parseInt(document.getElementById('places_disponibles').value);
    
    if (placesDispo > placesTotal) {
        e.preventDefault();
        alert('Les places disponibles ne peuvent pas dépasser le total!');
        return false;
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>