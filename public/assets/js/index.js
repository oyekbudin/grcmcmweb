document.addEventListener('DOMContentLoaded', function () {
    // INI PENGGANTI: const OPTIONS = {} dan OPTIONS_THUMBS
    var viewportNodeMainCarousel = document.querySelector('.embla__viewport');
    var viewportNodeThumbCarousel = document.querySelector('.embla-thumbs__viewport');

    var emblaApiMain = EmblaCarousel(viewportNodeMainCarousel, {});
    var emblaApiThumb = EmblaCarousel(viewportNodeThumbCarousel, { containScroll: 'keepSnaps', dragFree: true });

    // INI PENGGANTI: addThumbButtonClickHandlers()
    var thumbsSlides = document.querySelectorAll('.embla-thumbs__slide');
    thumbsSlides.forEach(function (thumb, index) {
        thumb.addEventListener('click', function () {
            emblaApiMain.scrollTo(index);
        });
    });

    // INI PENGGANTI: addToggleThumbButtonsActive()
    function onSelect() {
        var selected = emblaApiMain.selectedScrollSnap();
        thumbsSlides.forEach(function (thumb, index) {
            thumb.classList.toggle('embla-thumbs__slide--selected', index === selected);
        });
        emblaApiThumb.scrollTo(selected);
    }

    emblaApiMain.on('select', onSelect);
    onSelect();

    document.querySelector('.embla__prev').addEventListener('click', function () { emblaApiMain.scrollPrev(); });
    document.querySelector('.embla__next').addEventListener('click', function () { emblaApiMain.scrollNext(); });
});
