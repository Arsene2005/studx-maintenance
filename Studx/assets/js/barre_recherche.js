function toggleSearch() {
    let searchInput = document.getElementById("searchInput");
    searchInput.classList.toggle("active");
    
    if (searchInput.classList.contains("active")) {
        searchInput.focus(); // Met le curseur dans la barre directement
    }
}
