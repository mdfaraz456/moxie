<!-- Investefy Style Global Actions Modal -->

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="globalDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px !important;">
            <div class="modal-header-elite p-3 d-flex align-items-center justify-content-between border-bottom">
                <h6 class="modal-title fw-bold m-0 text-dark"><i class="las la-trash-alt me-1 text-danger fs-18"></i> Confirm Delete</h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="las la-exclamation-circle text-danger" style="font-size: 60px;"></i>
                </div>
                <h5 class="fw-bold text-dark">Are you sure?</h5>
                <p class="text-muted mb-0">You are about to delete this record. This process is irreversible and all associated data will be lost forever.</p>
                <input type="hidden" id="global-delete-id">
            </div>
            <div class="modal-footer-elite p-3 d-flex gap-2 justify-content-center border-top bg-light rounded-bottom">
                <button type="button" class="btn btn-light px-4 py-2 border fw-bold text-muted" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger px-4 py-2 fw-bold" id="btn-confirm-delete">Yes, Delete It</button>
            </div>
        </div>
    </div>
</div>

<!-- Status Change Confirmation Modal -->
<div class="modal fade" id="globalStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px !important;">
            <div class="modal-header-elite p-3 d-flex align-items-center justify-content-between border-bottom">
                <h6 class="modal-title fw-bold m-0 text-dark"><i class="las la-sync me-1 text-primary fs-18"></i> Change Status</h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="las la-info-circle text-primary" style="font-size: 60px;"></i>
                </div>
                <h5 class="fw-bold text-dark">Confirm Toggle?</h5>
                <p class="text-muted mb-0">You are requesting to change the visibility or status of this record. This will be reflected across the platform immediately.</p>
                <input type="hidden" id="global-status-id">
                <input type="hidden" id="global-status-new-value">
            </div>
            <div class="modal-footer-elite p-3 d-flex gap-2 justify-content-center border-top bg-light rounded-bottom">
                <button type="button" class="btn btn-light px-4 py-2 border fw-bold text-muted" data-bs-dismiss="modal">Keep Current</button>
                <button type="button" class="btn btn-primary px-4 py-2 fw-bold" id="btn-confirm-status">Confirm Change</button>
            </div>
        </div>
    </div>
</div>
