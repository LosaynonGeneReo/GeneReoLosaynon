document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('movieForm');
        const tableBody = document.getElementById('moviesBody');
        let movies = JSON.parse(localStorage.getItem('movies')) || [];

        function displayMovies() {
            tableBody.innerHTML = '';
            movies.forEach((movie, index) => {
                const row = tableBody.insertRow();
                row.innerHTML = `
                    <td>${movie.title}</td>
                    <td>${movie.status}</td>
                    <td><button class="toggleBtn" data-index="${index}">${movie.status === 'To Watch' ? 'Mark Watched' : 'Mark To Watch'}</button></td>
                `;
            });
        }

        function toggleStatus(index) {
            movies[index].status = movies[index].status === 'To Watch' ? 'Watched' : 'To Watch';
            localStorage.setItem('movies', JSON.stringify(movies));
            displayMovies();
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const title = document.getElementById('movieTitle').value;
            movies.push({ title: title, status: 'To Watch' });
            localStorage.setItem('movies', JSON.stringify(movies));
            document.getElementById('movieTitle').value = '';
            displayMovies();
        });

        // Make toggleStatus work with event delegation
        tableBody.addEventListener('click', function(e) {
            if (e.target.classList.contains('toggleBtn')) {
                const index = e.target.getAttribute('data-index');
                toggleStatus(index);
            }
        });

        displayMovies();
    });