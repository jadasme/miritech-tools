document.addEventListener('DOMContentLoaded', function () {

    const catalogs = document.querySelectorAll(
        '.miritech-services-catalog'
    );

    catalogs.forEach(function (catalog) {

        const filter = catalog.querySelector(
            '.miritech-category-filter'
        );

        if (!filter) return;

        const select = filter.querySelector('select');

        const cards = catalog.querySelectorAll(
            '.miritech-service-item'
        );

        filter.hidden = false;

        select.addEventListener('change', function () {

            const selected = select.value;

            cards.forEach(function (card) {

                const categories =
                    card.dataset.categories.split(' ');

                card.hidden =
                    selected !== 'all' &&
                    !categories.includes(selected);

            });

        });

    });

});