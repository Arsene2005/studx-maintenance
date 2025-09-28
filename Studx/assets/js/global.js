//js pour index.php
var swiper = new Swiper('.swiper-container', {
    loop: true,
    autoplay: {
        delay: 4000, // Défilement toutes les 4 secondes
    },
    speed: 1000, // Durée de la transition entre les diapositives (en ms), ici 1 seconde
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
});


const mediaRows = document.querySelectorAll(".part2_page1-media-row");
mediaRows.forEach(row => {
    const observer = new ResizeObserver(() => {
        const isScrollable = row.scrollWidth > row.clientWidth;
        if (isScrollable) {
            enableScroll(row);
        } else {
            disableScroll(row);
        }
    });
    observer.observe(row);

    const enableScroll = (row) => {
        row.addEventListener("wheel", handleScroll);
    };

    const disableScroll = (row) => {
        row.removeEventListener("wheel", handleScroll);
    };

    const handleScroll = (e) => {
        e.preventDefault();
        row.scrollLeft += e.deltaY;
    };
});





