document.addEventListener('DOMContentLoaded', function() {
    const voteButtons = document.querySelectorAll('.vote-button');

    voteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const commentId = this.getAttribute('data-comment-id');
            const voteType = this.getAttribute('data-vote-type');
            const nonce = this.getAttribute('data-nonce');
            const buttonElement = this;

            // Enviar la solicitud a WordPress con AJAX
            const data = new URLSearchParams();
            data.append('action', 'gp_denuncias_process_vote');
            data.append('comment_id', commentId);
            data.append('vote_type', voteType);
            data.append('nonce', nonce);

            fetch(gpDenunciasVote.ajax_url, {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar el conteo de votos en la interfaz
                    const voteCountElement = buttonElement.parentElement.querySelector(`.vote-count-${voteType}`);
                    voteCountElement.textContent = data.data.new_count;

                    // Opcional: Desactivar los botones para evitar múltiples clics del mismo usuario
                    buttonElement.parentElement.querySelectorAll('.vote-button').forEach(btn => btn.disabled = true);
                } else {
                    console.error('Error al procesar el voto: ', data.data.message);
                }
            })
            .catch(error => {
                console.error('Error en la solicitud Fetch:', error);
            });
        });
    });
});