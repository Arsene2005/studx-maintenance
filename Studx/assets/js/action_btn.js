document.addEventListener("DOMContentLoaded", function() {
    // Sélectionner tous les boutons "+"
    const addButtons = document.querySelectorAll('.part2_page1-add-button');

    addButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Récupérer l'ID du média à partir de l'élément parent (par exemple, data-media-id)
            const mediaId = button.closest('.part2_page1-media-item').dataset.mediaId;

            // Envoi de la requête AJAX pour ajouter ou supprimer le média de la watchlist
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../config/add_to_watchlist.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    if (xhr.responseText === 'added') {
                        button.classList.add('added');  // Vous pouvez changer l'apparence du bouton ici
                        button.innerHTML = '✔'; // Modifier l'icône ou le texte du bouton
                    } else if (xhr.responseText === 'removed') {
                        button.classList.remove('added');
                        button.innerHTML = '+'; // Remettre l'icône de base
                    }
                }
            };
            xhr.send('media_id=' + mediaId);
        });
    });
});




document.addEventListener("DOMContentLoaded", function() {
    // Sélectionner tous les boutons "like"
    const likeButtons = document.querySelectorAll('.part2_page1-like-button');

    likeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Récupérer l'ID du média à partir de l'élément parent (par exemple, data-media-id)
            const mediaId = button.closest('.part2_page1-media-item').dataset.mediaId;

            // Envoi de la requête AJAX pour liker ou déliker le média
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../config/like_media.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    if (xhr.responseText === 'liked') {
                        button.classList.add('liked'); // Changer l'apparence pour "liké"
                        button.innerHTML = '❤'; // Modifier l'icône ou le texte du bouton
                    } else if (xhr.responseText === 'unliked') {
                        button.classList.remove('liked'); // Réinitialiser l'apparence
                        button.innerHTML = '♡'; // Remettre l'icône de base
                    }
                }
            };
            xhr.send('media_id=' + mediaId);
        });
    });
});