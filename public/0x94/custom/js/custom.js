class paneLJS {
    constructor() {

        this.init();
    }
    panelUrl(path) {
        return '/0x94/' + path;
    }
    csrfToken() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    }
    notifyEvent() {
        let $alertComponent = $('#alert-component');
        console.log($alertComponent)
        if ($("body").find($alertComponent).length > 0) {
            $alertComponent.fadeIn(1000).delay(3000).fadeOut(1000, function () {
                $(this).remove();
            });
        }
    }

    createServiceFilePath() {
        if ($(".path").length > 0) {
            $('input[name^="options"]').click(function () {
                let $this = $(this);
                console.log($this, $this.is(":checked"));
                if ($this.is(":checked")) {
                    $(".path").removeClass("d-none");
                    $(".path").find("input").attr("required", true);
                }
            });
        }
    }

    mediaPopup() {
        if ($("[data-bs-target=\"#media-popup\"]").length > 0) {
            let $popup = $("[data-bs-target=\"#media-popup\"]");
            let $bindName = null; // dışarıda tanımla

            $popup.click(function () {
                let $inputName = $(this).data('bind');
                $bindName = $('[name=' + $inputName + ']'); // dışarıdaki değişkeni güncelle
            });

            let $media = '';
            $("body").on('click', '.file', function () {
                let $media = $(this);
                let $media_id = $media.data('id');
                $bindName.val($media_id);
                console.log($bindName, $media_id);
                $("#media-popup").modal('hide')
            });
        }
    }
    slugMaker() {
        if ($(".title").length > 0) {
            let $title = $(".title");
            $title.on('keyup', function () {
                let $slug = $(this).val();
                $slug = $slug.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
                $('[name="slug"]').val($slug);
            });
        }
    }

    editor() {
        if ($("#inject_code").length > 0) {
            const editor = ace.edit("inject_code");
            editor.setTheme("ace/theme/monokai");
            editor.session.setMode("ace/mode/php");
            editor.setOptions({
                fontSize: "14px",
                showPrintMargin: false
            });
            return editor;
        }
    }

    sendForm(route = null, data, callback = null) {
        if (route && data) {
            const result = null;
            $.ajax({
                type: 'POST',
                url: route,
                data: data,
                processData: false,
                contentType: false,
                success: function (response) {
                    const result = response;
                    if (response.status == 'success') {
                        toastr.success(response.message, "İşlem Başarılı");
                    }

                    if (typeof callback === 'function')
                        callback(response)
                },
                error: function (xhr, status, error) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        $.each(errors, function (key, messages) {
                            $.each(messages, function (i, msg) {
                                toastr.error(msg, 'Hata');
                            });
                        });
                    } else {
                        toastr.error('Bilinmeyen bir hata oluştu.', 'Hata');
                    }
                }
            });
            return result;
        }
    }

    linkSubmitForm() {
        if ($("form#linkSubmitForm").length > 0) {
            let self = this;
            let $form = $("form#linkSubmitForm");
            $form.submit(function () {
                let linkRoute = $form.attr("action");
                let linkData = new FormData(this);
                let editorValue = self.editor().getValue();
                linkData.append('kod', editorValue);

                let sendForm = self.sendForm(linkRoute, linkData, function (response) {
                    $(".submitBtn").attr("disabled", "disabled");
                    setTimeout(() => location.reload(true), 3000);
                });
                return false;
            });
        }
    }

    linkSubmitAjax() {
        if ($("form#ajaxForm").length > 0) {
            let self = this;
            let $form = $("form#ajaxForm");
            $form.submit(function () {
                let linkRoute = $form.attr("action");
                let linkData = new FormData(this);
                let sendForm = self.sendForm(linkRoute, linkData, function (response) {
                    $(".submitBtn").attr("disabled", "disabled");
                    setTimeout(() => location.reload(true), 2000);
                });
                return false;
            });
        }
    }

    notifyToastr() {
    }

    deleteItem() {
        if ($(".swall_delete").length > 0) {
            let $item = $('.swall_delete');
            $item.click(function () {
                let $delete_id = $(this).data('id');
                let $route = $(this).data('route');
                if ($item && $delete_id && $route) {
                    Swal.fire({
                        title: "Silmek istediğine emin misin?",
                        text: "Bu veriyi sileceksin!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Vazgeç",
                        confirmButtonText: "Onaylıyorum!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                type: 'POST',
                                url: $route,
                                dataType: 'json',
                                data: { id: $delete_id },
                                success: function (response) {
                                    Swal.fire({
                                        title: "Silindi!",
                                        text: "Your file has been deleted.",
                                        icon: "success"
                                    }).then(() => {
                                        location.reload();
                                    });
                                }, error: function (xhr, status, error) {
                                    // Hata durumunda da başka bir alert gösterebilirsiniz
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Hata!',
                                        text: 'Silme işlemi başarısız oldu.'
                                    });
                                }
                            })


                        }
                    });

                }

            })

        }
    }

    linkCheck() {
        $(".btn-check").click(function () {
            alert("test");
        })
    }
    init() {
        this.csrfToken();
        this.notifyEvent();
        this.createServiceFilePath();
        this.mediaPopup();
        this.slugMaker();
        this.editor();
        this.linkSubmitForm();
        this.notifyToastr();
        this.deleteItem();
        this.linkSubmitAjax();
        this.linkCheck();
    }
}


$(function () {
    const app = new paneLJS();

});