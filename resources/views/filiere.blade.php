<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Filières</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #2d3748;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        h1 i {
            color: #667eea;
            font-size: 36px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            margin: 5px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        .btn i {
            font-size: 16px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56, 239, 125, 0.5);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.5);
        }

        .btn-danger {
            background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(252, 70, 107, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(252, 70, 107, 0.5);
        }

        .btn-secondary {
            background: #718096;
            color: white;
        }

        .btn-secondary:hover {
            background: #4a5568;
        }

        .alert {
            padding: 16px 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideInDown 0.5s ease;
        }

        .alert i {
            font-size: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 16px;
            text-align: left;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-weight: 600;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        th:first-child {
            border-top-left-radius: 12px;
        }

        th:last-child {
            border-top-right-radius: 12px;
        }

        td {
            border-bottom: 1px solid #e2e8f0;
            color: #4a5568;
        }

        tr:hover td {
            background: #f7fafc;
        }

        tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }

        tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.3s;
            overflow-y: auto;
            backdrop-filter: blur(4px);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background-color: white;
            border-radius: 16px;
            padding: 0;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            animation: slideDown 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow: hidden;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            padding: 25px 35px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
            position: relative;
        }

        .modal-header.create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .modal-header.view {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .modal-header.edit {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .modal-header.delete {
            background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
            color: white;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .modal-icon {
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-body {
            padding: 35px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-footer {
            padding: 20px 35px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #f7fafc;
            border-top: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Detail View Styles */
        .detail-group {
            margin-bottom: 20px;
            padding: 18px;
            background: #f7fafc;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .detail-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-label i {
            color: #667eea;
        }

        .detail-value {
            color: #2d3748;
            font-size: 16px;
            font-weight: 500;
        }

        .filiere-info {
            background: #fff5f5;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid #fc466b;
        }

        .filiere-info p {
            margin: 8px 0;
            color: #2d3748;
        }

        .filiere-info strong {
            color: #fc466b;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                transform: translateY(-80px) scale(0.95);
                opacity: 0;
            }
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        @keyframes slideInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close-btn {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 24px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            line-height: 1;
            transition: all 0.3s ease;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) rotate(90deg);
        }

        .warning-text {
            margin-top: 20px;
            padding: 15px;
            background: #fff5f5;
            border-radius: 8px;
            color: #c53030;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-text i {
            font-size: 20px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            <i class="fas fa-graduation-cap"></i>
            Liste des Filières
        </h1>

        <!-- Messages flash -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Bouton Créer -->
        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
            <i class="fas fa-plus-circle"></i>
            Créer une nouvelle filière
        </button>

        <!-- Tableau des filières -->
        @if($filieres->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-barcode"></i> Code</th>
                            <th><i class="fas fa-tag"></i> Libellé</th>
                            <th><i class="fas fa-align-left"></i> Description</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filieres as $filiere)
                            <tr>
                                <td><strong>{{ $filiere->code_filiere }}</strong></td>
                                <td>{{ $filiere->label_filiere }}</td>
                                <td>{{ Str::limit($filiere->description_filiere, 50) }}</td>
                                <td>
                                    <div class="actions">
                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            onclick='openViewModal(@json($filiere))'
                                        >
                                            <i class="fas fa-eye"></i>
                                            Voir
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-warning"
                                            onclick='openEditModal(@json($filiere))'
                                        >
                                            <i class="fas fa-edit"></i>
                                            Modifier
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-danger"
                                            onclick="openDeleteModal('{{ $filiere->code_filiere }}', '{{ $filiere->label_filiere }}')"
                                        >
                                            <i class="fas fa-trash-alt"></i>
                                            Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <p style="font-size: 18px; margin-top: 15px;">Aucune filière trouvée. Commencez par en créer une !</p>
            </div>
        @endif
    </div>

    <!-- Modal Créer -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <div class="modal-header create">
                <i class="modal-icon fas fa-plus-circle"></i>
                <h2>Créer une nouvelle filière</h2>
                <button class="close-btn" onclick="closeCreateModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('filiere.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="create_code_filiere">
                            <i class="fas fa-barcode"></i> Code Filière *
                        </label>
                        <input
                            type="text"
                            id="create_code_filiere"
                            name="code_filiere"
                            placeholder="Ex: INFO-001"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="create_label_filiere">
                            <i class="fas fa-tag"></i> Libellé *
                        </label>
                        <input
                            type="text"
                            id="create_label_filiere"
                            name="label_filiere"
                            placeholder="Ex: Informatique"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="create_description_filiere">
                            <i class="fas fa-align-left"></i> Description *
                        </label>
                        <textarea
                            id="create_description_filiere"
                            name="description_filiere"
                            placeholder="Décrivez la filière..."
                            required
                        ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Voir -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header view">
                <i class="modal-icon fas fa-eye"></i>
                <h2>Détails de la filière</h2>
                <button class="close-btn" onclick="closeViewModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="detail-group">
                    <div class="detail-label">
                        <i class="fas fa-barcode"></i>
                        Code Filière
                    </div>
                    <div class="detail-value" id="view_code_filiere"></div>
                </div>

                <div class="detail-group">
                    <div class="detail-label">
                        <i class="fas fa-tag"></i>
                        Libellé
                    </div>
                    <div class="detail-value" id="view_label_filiere"></div>
                </div>

                <div class="detail-group">
                    <div class="detail-label">
                        <i class="fas fa-align-left"></i>
                        Description
                    </div>
                    <div class="detail-value" id="view_description_filiere"></div>
                </div>

                <div class="detail-group">
                    <div class="detail-label">
                        <i class="fas fa-calendar-plus"></i>
                        Créé le
                    </div>
                    <div class="detail-value" id="view_created_at"></div>
                </div>

                <div class="detail-group">
                    <div class="detail-label">
                        <i class="fas fa-calendar-check"></i>
                        Mis à jour le
                    </div>
                    <div class="detail-value" id="view_updated_at"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeViewModal()">
                    <i class="fas fa-arrow-left"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Modifier -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header edit">
                <i class="modal-icon fas fa-edit"></i>
                <h2>Modifier la filière</h2>
                <button class="close-btn" onclick="closeEditModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_code_filiere">
                            <i class="fas fa-barcode"></i> Code Filière *
                        </label>
                        <input
                            type="text"
                            id="edit_code_filiere"
                            name="code_filiere"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="edit_label_filiere">
                            <i class="fas fa-tag"></i> Libellé *
                        </label>
                        <input
                            type="text"
                            id="edit_label_filiere"
                            name="label_filiere"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="edit_description_filiere">
                            <i class="fas fa-align-left"></i> Description *
                        </label>
                        <textarea
                            id="edit_description_filiere"
                            name="description_filiere"
                            required
                        ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Mettre à jour
                    </button>
                </div>
                <button type="submit" class="btn btn-primary">
                💾 Enregistrer
                </button>
                <a href="{{ route('filiere.index') }}" class="btn btn-secondary">
                    ↩️ Retour
                </a>

            </form>
        </div>
    </div>

    <!-- Modal Supprimer -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header delete">
                <i class="modal-icon fas fa-exclamation-triangle"></i>
                <h2>Confirmation de suppression</h2>
                <button class="close-btn" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p style="font-size: 16px; color: #2d3748; margin-bottom: 20px;">
                    Êtes-vous sûr de vouloir supprimer cette filière ?
                </p>
                <div class="filiere-info">
                    <p><strong><i class="fas fa-barcode"></i> Code :</strong> <span id="delete_code"></span></p>
                    <p><strong><i class="fas fa-tag"></i> Libellé :</strong> <span id="delete_label"></span></p>
                </div>
                <div class="warning-text">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Cette action est irréversible !</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                    Annuler
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i>
                        Oui, supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ===== Modal Créer =====
        function openCreateModal() {
            document.getElementById('createModal').classList.add('show');
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.remove('show');
            document.getElementById('createModal').querySelector('form').reset();
        }

        // ===== Modal Voir =====
        function openViewModal(filiere) {
            document.getElementById('view_code_filiere').textContent = filiere.code_filiere;
            document.getElementById('view_label_filiere').textContent = filiere.label_filiere;
            document.getElementById('view_description_filiere').textContent = filiere.description_filiere;

            const createdDate = new Date(filiere.created_at);
            const updatedDate = new Date(filiere.updated_at);

            document.getElementById('view_created_at').textContent = createdDate.toLocaleString('fr-FR');
            document.getElementById('view_updated_at').textContent = updatedDate.toLocaleString('fr-FR');

            document.getElementById('viewModal').classList.add('show');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.remove('show');
        }

        // ===== Modal Modifier =====
        function openEditModal(filiere) {
            document.getElementById('edit_code_filiere').value = filiere.code_filiere;
            document.getElementById('edit_label_filiere').value = filiere.label_filiere;
            document.getElementById('edit_description_filiere').value = filiere.description_filiere;

            const form = document.getElementById('editForm');
            form.action = `/filieres/${filiere.code_filiere}`;

            document.getElementById('editModal').classList.add('show');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }

        // ===== Modal Supprimer =====
        function openDeleteModal(codeFiliere, labelFiliere) {
            document.getElementById('delete_code').textContent = codeFiliere;
            document.getElementById('delete_label').textContent = labelFiliere;

            const form = document.getElementById('deleteForm');
            form.action = `/filieres/${codeFiliere}`;

            document.getElementById('deleteModal').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
        }

        // ===== Fermeture globale =====
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('show');
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.classList.remove('show');
                });
            }
        });

        // Ouvrir automatiquement le modal de création si erreurs de validation
        @if($errors->any() && old('_method') === null)
            openCreateModal();
            @if(old('code_filiere'))
                document.getElementById('create_code_filiere').value = "{{ old('code_filiere') }}";
            @endif
            @if(old('label_filiere'))
                document.getElementById('create_label_filiere').value = "{{ old('label_filiere') }}";
            @endif
            @if(old('description_filiere'))
                document.getElementById('create_description_filiere').value = "{{ old('description_filiere') }}";
            @endif
        @endif

        // Afficher les erreurs de validation dans les modals
        @if($errors->any())
            const errorHtml = `
                <div class="alert alert-error" style="margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Erreurs de validation :</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            `;

            const modalBody = document.querySelector('.modal.show .modal-body');
            if (modalBody) {
                modalBody.insertAdjacentHTML('afterbegin', errorHtml);
            }
        @endif
    </script>
</body>
</html>
