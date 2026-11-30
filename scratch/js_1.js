
// Live Search & Handler Modal Tambah Parameter Sesi (Poin 11)
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('searchMasterSesiModal');
    var items = document.querySelectorAll('.master-sesi-item');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var q = this.value.toLowerCase().trim();
            items.forEach(function(item) {
                var s = item.getAttribute('data-search') || '';
                item.style.display = (!q || s.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    var hiddenInput = document.getElementById('tambah_param_method_id');
    var cardPreview = document.getElementById('cardSelectedParamPreview');
    var previewNama = document.getElementById('previewParamNama');
    var previewMeta = document.getElementById('previewParamMeta');
    var selTemplate = document.getElementById('selTemplateIdModal');
    var btnSubmit = document.getElementById('btnSubmitTambahParamSesi');

    document.querySelectorAll('.btn-select-param-sesi').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var mId = this.getAttribute('data-id');
            var mParam = this.getAttribute('data-param');
            var mZa = this.getAttribute('data-za');
            var mSediaan = this.getAttribute('data-sediaan');
            var mMetode = this.getAttribute('data-metode');
            var mSyarat = this.getAttribute('data-syarat');
            var mTplId = this.getAttribute('data-tpl-id');

            if (hiddenInput) hiddenInput.value = mId;
            if (previewNama) previewNama.textContent = mParam;
            if (previewMeta) previewMeta.textContent = mZa + (mSediaan ? ' (' + mSediaan + ')' : '') + ' • ' + mMetode + ' • Syarat: ' + mSyarat;
            if (selTemplate && mTplId) selTemplate.value = mTplId;

            if (cardPreview) cardPreview.classList.remove('d-none');
            if (btnSubmit) btnSubmit.disabled = false;

            // Highlight baris terpilih
            document.querySelectorAll('.master-sesi-item').forEach(function(row) {
                row.classList.remove('table-primary');
            });
            var selRow = document.getElementById('row_master_sesi_' + mId);
            if (selRow) selRow.classList.add('table-primary');
        });
    });
});
