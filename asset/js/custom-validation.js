$(document).ready(function () {
    // Matikan validasi bawaan browser (HTML5 tooltip) agar custom JS kita bisa berjalan
    $("form").attr("novalidate", "novalidate");

    // Implementasi Validasi Massal Global
    // Mencegat event submit pada fase CAPTURE (sebelum mencapai elemen form)
    // Ini memastikan validasi berjalan LEBIH DULU daripada listener .on('submit') di masing-masing halaman.
    document.addEventListener("submit", function (event) {
        var form = $(event.target);
        if (!form.is("form")) return;

        var btn = form.find("button[type='submit'], button[id*='simpan'], button[id*='btn']").first();

        // Kita cek apakah ada field wajib, dan abaikan yang disabled
        var requiredFields = form.find('input[required]:not(:disabled), select[required]:not(:disabled), textarea[required]:not(:disabled)').not('#new_alergi, #reg_form_alergi, #alergi, #daf_alergi, #daf_asu_alergi, #tmb_alergi, #edt_alergi');

        var isValid = true;
        var firstErrorField = null;

        // Bersihkan pesan error sebelumnya
        form.find(".form-control.has-error").removeClass("has-error");
        form.find(".global-error-msg").remove();

        requiredFields.each(function () {
            var field = $(this);
            var val = field.val();

            if (val === null || val.trim() === "") {
                isValid = false;
                if (!firstErrorField) firstErrorField = field;

                // Tambahkan class error untuk mengubah border jadi merah
                field.addClass("has-error");

                // Cek apakah field ini di dalam input-group
                var parent = field.closest('.input-group');
                var injectTarget = parent.length > 0 ? parent : field;

                // Suntikkan teks error
                injectTarget.after('<div class="global-error-msg"><i class="fas fa-exclamation-circle"></i> Belum diisi</div>');
            }
        });

        if (!isValid) {
            // Jika ada error, HENTIKAN submit (membatalkan click)
            event.preventDefault();
            event.stopImmediatePropagation();

            // Fokus ke elemen error pertama
            firstErrorField.focus();
            return false;
        }

        // Jika valid, ubah tombol jadi loading sesaat (jika tidak via AJAX)
        // Karena form di-submit manual atau via AJAX, kita beri efek loading
        if (btn.length > 0) {
            var originalText = btn.html();
            btn.data('original-text', originalText);
            btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
        }
    }, true); // true = useCapture (mencegat sebelum event turun ke form)

    // Bersihkan pesan error saat modal ditutup atau dibuka
    $('.modal').on('hidden.bs.modal show.bs.modal', function () {
        $(this).find(".form-control.has-error").removeClass("has-error");
        $(this).find(".global-error-msg").remove();

        // Kembalikan teks asli tombol submit jika sedang loading
        var btn = $(this).find("form button[type='submit']");
        if (btn.data('original-text')) {
            btn.html(btn.data('original-text'));
            btn.removeData('original-text');
        }
    });

    // Tambahan untuk Datepicker Design
    if ($.fn.datepicker) {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    }

    // Tambahan untuk Dropdown dengan Search (Select2 jika ada)
    if ($.fn.select2) {
        $('select.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    }

    // INTERCEPTOR GLOBAL UNTUK SWEETALERT VALIDASI
    // Secara otomatis mengubah semua alert "Data Belum Lengkap" menjadi validasi inline
    // tanpa perlu mengubah ratusan file form satu per satu.
    if (typeof Swal !== 'undefined') {
        var originalSwalFire = Swal.fire;
        Swal.fire = function () {
            var args = arguments;
            var title = '';

            var text = '';

            if (args.length >= 1) {
                if (typeof args[0] === 'string') {
                    title = args[0];
                    if (args.length >= 2 && typeof args[1] === 'string') {
                        text = args[1];
                    }
                } else if (typeof args[0] === 'object') {
                    title = args[0].title || '';
                    text = args[0].text || '';
                }
            }

            var isValidationError =
                title === 'Data Belum Lengkap' ||
                title === 'Maaf Data Belum Lengkap' ||
                title === 'Peringatan' ||
                text.toLowerCase().includes('isi ');

            // INTERCEPTOR UNTUK CONFIRM HAPUS
            var isDeleteConfirm = (title.toLowerCase().includes('hapus') || text.toLowerCase().includes('hapus') || text.toLowerCase().includes('menghapus')) &&
                args.length > 0 && typeof args[0] === 'object' && args[0].showCancelButton;

            if (isDeleteConfirm) {
                var newArgs = Object.assign({}, args[0]);
                var bodyText = text || newArgs.text || 'Data ini akan dihapus.';
                var titleText = title || newArgs.title || 'Hapus Data';

                if (titleText.toLowerCase().includes('yakin') && text.toLowerCase().includes('hapus')) {
                    titleText = 'Hapus Data';
                }

                newArgs.title = '';
                newArgs.html = `
                    <div style="text-align: left;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <h5 style="font-weight: 600; color: #111827; font-size: 18px; margin: 0;">${titleText}</h5>
                            <button type="button" class="custom-swal-close" aria-label="Close" style="display: flex; font-size: 20px; font-weight: 300; opacity: 0.6; background: transparent; border: none; outline: none; cursor: pointer; padding: 0; margin: 0;">&times;</button>
                        </div>
                        <div style="color: #475569; font-size: 14px; margin-bottom: 24px;">
                            ${bodyText}
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                            <button type="button" class="custom-swal-cancel" style="background-color: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 500; cursor: pointer; margin-right: 8px;">Batal</button>
                            <button type="button" class="custom-swal-confirm" style="background-color: #ef4444; color: white; border: none; border-radius: 6px; padding: 8px 24px; font-size: 13px; font-weight: 500; cursor: pointer;">${newArgs.confirmButtonText || 'Hapus'}</button>
                        </div>
                    </div>
                `;
                newArgs.showConfirmButton = false;
                newArgs.showCancelButton = false;
                newArgs.showCloseButton = false;
                newArgs.padding = '24px';
                newArgs.width = '500px';
                newArgs.customClass = 'custom-hapus-swal';

                // Tambahkan CSS custom sekali saja
                if (!document.getElementById('custom-swal-style')) {
                    $('head').append('<style id="custom-swal-style">.custom-hapus-swal { border-radius: 12px !important; } .custom-swal-confirm:hover { background-color: #dc2626 !important; }</style>');
                }

                return new Promise((resolve) => {
                    newArgs.onOpen = (popup) => {
                        if (!popup) popup = Swal.getPopup();
                        const confirmBtn = popup.querySelector('.custom-swal-confirm');
                        const closeBtn = popup.querySelector('.custom-swal-close');
                        const cancelBtn = popup.querySelector('.custom-swal-cancel');

                        if (confirmBtn) {
                            confirmBtn.onclick = () => {
                                Swal.close();
                                resolve({ isConfirmed: true, value: true });
                            };
                        }
                        if (closeBtn) {
                            closeBtn.onclick = () => {
                                Swal.close();
                                resolve({ isConfirmed: false, isDismissed: true, dismiss: 'close' });
                            };
                        }
                        if (cancelBtn) {
                            cancelBtn.onclick = () => {
                                Swal.close();
                                resolve({ isConfirmed: false, isDismissed: true, dismiss: 'cancel' });
                            };
                        }
                    };
                    originalSwalFire(newArgs).then((result) => {
                        // Handle Escape key or backdrop click
                        if (result.dismiss) {
                            resolve({ isConfirmed: false, isDismissed: true, dismiss: result.dismiss });
                        }
                    });
                });
            }

            if (isValidationError) {
                var focusedElement = document.activeElement;
                if (focusedElement && (focusedElement.tagName === 'INPUT' || focusedElement.tagName === 'SELECT' || focusedElement.tagName === 'TEXTAREA') && focusedElement.id !== 'new_alergi' && focusedElement.id !== 'reg_form_alergi' && focusedElement.id !== 'alergi' && focusedElement.id !== 'daf_alergi' && focusedElement.id !== 'daf_asu_alergi' && focusedElement.id !== 'keterangan_alergi' && focusedElement.id !== 'tmb_alergi' && focusedElement.id !== 'edt_alergi') {
                    var field = $(focusedElement);
                    var form = field.closest("form");

                    if (form.length > 0) {
                        form.find(".form-control.has-error").removeClass("has-error");
                        form.find(".global-error-msg").remove();

                        // Hapus status loading dari tombol submit jika ada
                        var btn = form.find("button[type='submit'], button[id*='simpan'], button[id*='btn']");
                        btn.each(function () {
                            if ($(this).data('original-text')) {
                                $(this).html($(this).data('original-text'));
                                $(this).removeData('original-text');
                                $(this).removeClass('disabled').prop('disabled', false);
                            }
                        });
                    } else {
                        $(".form-control.has-error").removeClass("has-error");
                        $(".global-error-msg").remove();
                    }

                    // Terapkan style inline
                    field.addClass("has-error");
                    var parent = field.closest('.input-group');
                    var injectTarget = parent.length > 0 ? parent : field;
                    injectTarget.after('<div class="global-error-msg"><i class="fas fa-exclamation-circle"></i> Belum diisi</div>');

                    // Berpura-pura SweetAlert ditutup agar tidak memicu eksekusi lanjutan jika ada .then()
                    return Promise.resolve({ value: false, dismiss: 'cancel' });
                }
            }

            return originalSwalFire.apply(this, args);
        };
    }
});
