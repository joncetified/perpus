<!-- Global Custom Confirmation Modal -->
<div id="globalModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title" id="globalModalTitle">Konfirmasi</h3>
        </div>
        <div class="modal-body">
            <p id="globalModalMessage">Apakah Anda yakin?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal btn-modal-cancel" onclick="closeGlobalModal()">Batal</button>
            <a href="#" id="globalConfirmBtn" class="btn-modal btn-modal-confirm">Ya, Lanjutkan</a>
        </div>
    </div>
</div>

</div>
<script src="{{ asset('js/js.js') }}?v={{ time() + 1 }}"></script>
<script src="{{ asset('js/script.js') }}?v={{ time() + 1 }}"></script>
    <div style="text-align: center; padding: 20px; color: #666; font-size: 0.9em;">
        &copy; {{ date('Y') }} {{ App\Http\Controllers\MyController::getSetting('company_name', 'Perpustakaan Daerah') }}. All rights reserved.
    </div>
</body>
</html>
