jQuery(function ($) {
    var fenetre;

    // Clic sur "Choisir un PDF" → ouvre la médiathèque
    $('#acteur_pdf_choisir').on('click', function (e) {
        e.preventDefault();

        if (!fenetre) {
            fenetre = wp.media({
                title: 'Choisir un PDF',
                button: { text: 'Utiliser ce PDF' },
                library: { type: 'application/pdf' }, // affiche seulement les PDF
                multiple: false
            });

            // Quand on a choisi un fichier
            fenetre.on('select', function () {
                var fichier = fenetre.state().get('selection').first().toJSON();
                $('#acteur_pdf').val(fichier.id);          // on met l'ID dans le champ caché
                $('#acteur_pdf_nom').text(fichier.filename); // on affiche le nom
            });
        }

        fenetre.open();
    });

    // Clic sur "Retirer"
    $('#acteur_pdf_retirer').on('click', function (e) {
        e.preventDefault();
        $('#acteur_pdf').val('');
        $('#acteur_pdf_nom').text('Aucun fichier');
    });
});