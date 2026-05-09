<div class="action-buttons" style="display: flex; gap: 10px; margin: 20px 0; justify-content: center;">
    <a href="ajouter_pharmacie.php" class="btn btn-add">
        <i class="fas fa-plus"></i> Ajouter
    </a>
    <a href="supprimer_pharmacie.php" class="btn btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette pharmacie ?')">
        <i class="fas fa-trash-alt"></i> Supprimer
    </a>
</div>

<style>
    .btn {
        padding: 10px 15px;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s;
    }

    .btn-add {
        background-color: #28a745;
    }

    .btn-delete {
        background-color: #dc3545;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
</style>