<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="text-center mb-4">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </h2>
                
                <form action="/login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            required
                            placeholder="votre.email@email.fr"
                        >
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Mot de passe
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            required
                            placeholder="Votre mot de passe"
                        >
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Se connecter
                        </button>
                        
                        <a href="/" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </form>
                
                <hr class="my-4">
                
                <div class="alert alert-info">
                    <strong><i class="fas fa-info-circle"></i> Compte de test:</strong><br>
                    <small>
                        Email: alexandre.martin@email.fr<br>
                        Mot de passe: password123
                    </small>
                </div>
                
                <div class="alert alert-warning">
                    <strong><i class="fas fa-user-shield"></i> Compte admin:</strong><br>
                    <small>
                        Email: admin@touche-pas-au-klaxon.fr<br>
                        Mot de passe: password123
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>