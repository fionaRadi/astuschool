document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('user-search-input');
    const resultsContainer = document.getElementById('search-results-container');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value;

            if (query.length === 0) {
                resultsContainer.innerHTML = '';
                resultsContainer.style.display = 'none';
                return;
            }

            fetch('search_users_backend.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(users => {
                    resultsContainer.innerHTML = '';

                    if (users.length > 0) {
                        resultsContainer.style.display = 'block';

                        users.forEach(user => {
                            // Determine link based on friendship status
                            // is_friend comes from the SQL query (1 or 0)
                            let linkUrl = '';
                            let statusText = '';

                                                        
                            if (user.is_friend == 1) {
                                linkUrl = './message_details.php?destination=' + user.user_id;
                                statusText = '<span class="search-result-status">(Ami)</span>';
                            } else {
                                linkUrl = './profil.php?id=' + user.user_id;
                            }

                            const userSection = document.createElement('a');
                            userSection.href = linkUrl;
                            userSection.className = 'no-style-link';
                            
                            userSection.innerHTML = `
                                <section class="profil-container-info search-result-item">
                                    <img src="${user.image_path}" alt="Profil" class="search-result-img">
                                    <div>
                                        <h3 class="search-result-name">${user.username} ${statusText}</h3>
                                    </div>
                                </section>
                            `;

                            resultsContainer.appendChild(userSection);
                        });
                    } else {
                        resultsContainer.style.display = 'block';
                        resultsContainer.innerHTML = '<p class="search-no-result">Aucun utilisateur trouvé.</p>';
                    }
                })
                .catch(error => console.error('Erreur:', error));
        });
    }
});
