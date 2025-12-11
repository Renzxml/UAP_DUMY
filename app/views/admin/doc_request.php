<link rel="stylesheet" href="css/admin.css">

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold text-success">
                <i class="fas fa-file-alt me-2"></i>Document Request Management
            </h1>
            <p class="text-muted">Manage document guides for students</p>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show">
            <?= $_SESSION['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- Add/Edit Document Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0" id="formTitle">
                        <i class="fas fa-plus me-2"></i>Add New Document
                    </h5>
                </div>
                <div class="card-body">
                    <form id="documentForm" method="POST" action="/admin/doc-request/add">
                        <input type="hidden" id="documentId" name="id">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Document Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Short Description</label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Academic Records">Academic Records</option>
                                <option value="Certificates">Certificates</option>
                                <option value="Other Documents">Other Documents</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="steps" class="form-label">Step-by-step Guide</label>
                            <textarea class="form-control" id="steps" name="steps" rows="5" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Add Document
                            </button>
                            <button type="button" class="btn btn-secondary" id="cancelBtn" style="display: none;">
                                <i class="fas fa-times me-1"></i> Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Documents List -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Existing Documents
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($documents)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-file-excel fa-2x mb-2"></i><br>
                                            No documents found
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($doc['title']) ?></td>
                                            <td><?= htmlspecialchars($doc['description']) ?></td>
                                            <td>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($doc['category']) ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $doc['status'] === 'active' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($doc['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary me-1" 
                                                        onclick="editDocument(<?= $doc['id'] ?>)"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" action="/admin/doc-request/delete" 
                                                      class="d-inline" 
                                                      onsubmit="return confirm('Are you sure you want to delete this document?')">
                                                    <input type="hidden" name="id" value="<?= $doc['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editDocument(id) {
    fetch('/admin/doc-request/get?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const doc = data.document;
                
                // Update form
                document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Document';
                document.getElementById('documentId').value = doc.id;
                document.getElementById('title').value = doc.title;
                document.getElementById('description').value = doc.description;
                document.getElementById('category').value = doc.category;
                document.getElementById('steps').value = doc.steps;
                document.getElementById('status').value = doc.status;
                
                // Update form action and button
                document.getElementById('documentForm').action = '/admin/doc-request/update';
                document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-1"></i> Update Document';
                document.getElementById('cancelBtn').style.display = 'block';
                
                // Scroll to form
                document.getElementById('documentForm').scrollIntoView({ behavior: 'smooth' });
            } else {
                alert('Error loading document: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading document');
        });
}

document.getElementById('cancelBtn').addEventListener('click', function() {
    resetForm();
});

function resetForm() {
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus me-2"></i>Add New Document';
    document.getElementById('documentForm').reset();
    document.getElementById('documentId').value = '';
    document.getElementById('documentForm').action = '/admin/doc-request/add';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-1"></i> Add Document';
    document.getElementById('cancelBtn').style.display = 'none';
}
</script>