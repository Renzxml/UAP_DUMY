
<div class="container-fluid py-4" style="margin-top: 2rem;">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-center fw-bold text-success">Document Request Guide</h1>
            <p class="text-center text-muted">Follow this guide to request your academic records and certificates</p>
        </div>
    </div>
    
    <div class="row">
        <!-- Left side: document cards -->
        <div class="col-lg-8">
            <div id="documentList" class="row">
                <?php if (empty($documents)): ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-file-excel fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No documents found</h4>
                        <p class="text-muted">Please check back later for available documents</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($documents as $doc): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card doc-card shadow-sm h-100" 
                                 data-bs-toggle="modal" 
                                 data-bs-target="#modal<?= $doc['id'] ?>" 
                                 style="cursor:pointer;">
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-secondary"><?= htmlspecialchars($doc['category']) ?></span>
                                    </div>
                                    <h5 class="fw-bold flex-grow-1"><?= htmlspecialchars($doc['title']) ?></h5>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($doc['description']) ?></p>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="modal<?= $doc['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $doc['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title" id="modalLabel<?= $doc['id'] ?>">
                                                <?= htmlspecialchars($doc['title']) ?>
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="fw-bold">Category: <?= htmlspecialchars($doc['category']) ?></p>
                                            <h6>Step-by-step Guide:</h6>
                                            <div class="bg-light p-3 rounded">
                                                <?= nl2br(htmlspecialchars($doc['steps'])) ?>
                                            </div>
                                            <p class="mt-3">For detailed instructions, please visit the Registrar's Office or contact them directly.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-success" onclick="printGuide(<?= $doc['id'] ?>)">
                                                <i class="fas fa-print me-1"></i> Print Guide
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Right side background section -->
        <div class="col-lg-4">
            <div class="doc-page-right text-white p-4 d-flex flex-column justify-content-center align-items-center h-100" 
                 style="background: linear-gradient(135deg, #fd7e14, #ff922b); border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3 class="fw-bold mb-3">Document Request Guide</h3>
                <p class="mb-4">Follow this guide to request your academic records.</p>
                
                <div class="w-100 mb-4">
                    <h5 class="mb-3">General Process</h5>
                    <div class="step-item" style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background-color: rgba(255,255,255,0.1); border-radius: 8px;">
                        <div class="step-number" style="width: 30px; height: 30px; background-color: white; color: #fd7e14; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 15px; flex-shrink: 0;">1</div>
                        <div>Select the document you need</div>
                    </div>
                    <div class="step-item" style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background-color: rgba(255,255,255,0.1); border-radius: 8px;">
                        <div class="step-number" style="width: 30px; height: 30px; background-color: white; color: #fd7e14; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 15px; flex-shrink: 0;">2</div>
                        <div>Review the requirements and steps</div>
                    </div>
                    <div class="step-item" style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background-color: rgba(255,255,255,0.1); border-radius: 8px;">
                        <div class="step-number" style="width: 30px; height: 30px; background-color: white; color: #fd7e14; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 15px; flex-shrink: 0;">3</div>
                        <div>Visit the Registrar's Office</div>
                    </div>
                    <div class="step-item" style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background-color: rgba(255,255,255,0.1); border-radius: 8px;">
                        <div class="step-number" style="width: 30px; height: 30px; background-color: white; color: #fd7e14; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 15px; flex-shrink: 0;">4</div>
                        <div>Submit your request and payment</div>
                    </div>
                </div>
                
                <img src="public/images/docimage.png" 
                     alt="Document Image" 
                     class="img-fluid rounded shadow"
                     style="max-width: 100%;">
                     
                <div class="mt-4 text-center">
                    <p><i class="fas fa-clock me-2"></i>Processing Time: 3-5 working days</p>
                    <p><i class="fas fa-phone me-2"></i>Contact: registrar@university.edu</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.doc-card {
    transition: all 0.3s ease;
    border-left: 4px solid #198754;
}

.doc-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.1) !important;
    border-left: 4px solid #fd7e14;
}

.modal-content {
    border-radius: 10px;
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, #198754, #20c997);
}
</style>

<script>
function printGuide(docId) {
    const modal = document.getElementById('modal' + docId);
    const title = modal.querySelector('.modal-title').textContent;
    const category = modal.querySelector('.fw-bold').textContent.replace('Category: ', '');
    const steps = modal.querySelector('.bg-light').textContent;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>${title} - Request Guide</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                h1 { color: #198754; }
                .steps { margin-left: 20px; white-space: pre-line; }
            </style>
        </head>
        <body>
            <h1>${title}</h1>
            <p><strong>Category:</strong> ${category}</p>
            <h3>Step-by-step Guide:</h3>
            <div class="steps">${steps}</div>
            <p><strong>Note:</strong> For detailed instructions, please visit the Registrar's Office or contact them directly.</p>
            <p><em>Printed on: ${new Date().toLocaleDateString()}</em></p>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>