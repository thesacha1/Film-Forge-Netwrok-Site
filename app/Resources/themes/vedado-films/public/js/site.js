$(document).ready(function(){
    $("a").on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top
            }, 250, function(){
            window.location.hash = hash;
          });
        }
    });
    $(".image-modal").on("click", function(e) {
        e.preventDefault();
        var image = $(this).data('image');
        var title = $(this).data('title');
        var target = $(this).data('target');
        var modal = $("#" + target);
        var modalImage = modal.find("#c-modal-image-image");
        var modalTitle = modal.find("#c-modal-image-title");
        modalImage.attr("src", image);
        modalTitle.text(title);
        modal.modal("show");
        //$('#media-poster').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
    });
});