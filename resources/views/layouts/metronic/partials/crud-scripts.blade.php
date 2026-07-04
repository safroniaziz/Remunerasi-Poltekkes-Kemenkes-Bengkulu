<script>
    // Helper global (aman didefinisikan ulang).
    window.initMetronicDataTable = function (tableId, searchId) {
        var table = $(tableId).DataTable({
            responsive: true,
            dom: 'rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            pageLength: 10,
            order: [],
        });
        if (searchId) {
            $(searchId).on('keyup', function () {
                table.search(this.value).draw();
            });
        }
        return table;
    };

    window.showMetronicModal = function (modalId) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById(modalId)).show();
    };

    window.metronicAjaxError = function (message) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: message || 'Terjadi kesalahan.',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-danger' }
        });
    };

    // Guard: pastikan binding event & notifikasi flash hanya dipasang sekali,
    // walau partial ini ter-include lebih dari sekali dalam satu halaman.
    // Tanpa ini, submit .form-ajax bisa memicu dua AJAX sekaligus sehingga Swal
    // sukses pertama langsung tertutup (digantikan yang kedua) dan redirect
    // berjalan sebelum notifikasi sempat terlihat.
    if (!window.__metronicCrudBound) {
        window.__metronicCrudBound = true;

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $(document).on('submit', '.form-ajax', function (e) {
            e.preventDefault();
            var $form = $(this);

            if ($form.data('submitting')) {
                return;
            }
            $form.data('submitting', true);

            var $btn = $form.find('.btnSubmit');
            var originalBtn = $btn.html();
            $btn.attr('disabled', true).html('<span class="spinner-border spinner-border-sm align-middle me-2"></span>Menyimpan...');

            $.ajax({
                url: $form.attr('action'),
                type: $form.attr('method'),
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function (res) {
                    var target = (res && res.url) ? res.url : null;
                    var redirected = false;
                    var go = function () {
                        if (redirected) return;
                        redirected = true;
                        if (target) {
                            window.location.href = target;
                        } else {
                            window.location.reload();
                        }
                    };
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: (res && res.text) ? res.text : 'Data berhasil disimpan.',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false,
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-primary' }
                    }).then(go);
                },
                error: function (xhr) {
                    $form.data('submitting', false);
                    var msg = (xhr.responseJSON && xhr.responseJSON.text) ? xhr.responseJSON.text : 'Terjadi kesalahan, silakan coba lagi.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: msg,
                        confirmButtonText: 'Mengerti',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-danger' }
                    });
                    $btn.attr('disabled', false).html(originalBtn);
                }
            });
        });

        $(document).on('click', '.btn-action', function () {
            var $btn = $(this);
            Swal.fire({
                title: $btn.data('title') || 'Apakah Anda yakin?',
                text: $btn.data('text') || 'Harap periksa kembali sebelum melanjutkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: $btn.data('confirm') || 'Ya, lanjutkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-light'
                }
            }).then(function (result) {
                if (!result.isConfirmed) return;
                var $form = $('<form>', { method: 'POST', action: $btn.data('url'), style: 'display:none' });
                $form.append($('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }));
                var method = $btn.data('method') || 'POST';
                if (method !== 'POST') {
                    $form.append($('<input>', { type: 'hidden', name: '_method', value: method }));
                }
                $('body').append($form);
                $form.submit();
            });
        });
    }

    // Notifikasi flash (hasil aksi yang redirect) - hanya sekali per halaman.
    @if (session('message') || session('success') || session('error'))
        if (!window.__metronicFlashShown) {
            window.__metronicFlashShown = true;
            $(function () {
                @if (session('message'))
                    Swal.fire({
                        icon: @json(session('alert-type', 'success') === 'error' ? 'error' : 'success'),
                        title: @json(session('alert-type') === 'error' ? 'Gagal!' : 'Berhasil!'),
                        text: @json(session('message')),
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                @elseif (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: @json(session('success')),
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                @elseif (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: @json(session('error')),
                        confirmButtonText: 'Mengerti',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-danger' }
                    });
                @endif
            });
        }
    @endif
</script>
