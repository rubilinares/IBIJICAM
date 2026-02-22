<script>
    document.getElementById('archivos').addEventListener('change', function(e) {
        var listaArchivos = document.getElementById('lista-archivos');
        listaArchivos.innerHTML = '';

        var archivos = e.target.files;
        for (var i = 0; i < archivos.length; i++) {
            var archivo = archivos[i];
            var listItem = document.createElement('div');
            listItem.classList.add('cont-pe');

            var extension = archivo.name.split('.').pop().toLowerCase();
            var icono;
            if (extension === 'doc' || extension === 'docx') {
                icono = '<i class="sep fa-solid fa-file-word"></i>';
            } else if (extension === 'xls' || extension === 'xlsx') {
                icono = '<i class="sep fa-solid fa-file-excel"></i>';
            } else if (extension === 'pdf') {
                icono = '<i class="sep fa-solid fa-file-pdf"></i>';
            }

            var html = `
                ${icono}
                <div class="columns">
                    <p class="sep">${archivo.name}</p>
                    <p class="sep">${formatBytes(archivo.size)}</p>
                </div>
            `;
            listItem.innerHTML = html;

            listaArchivos.appendChild(listItem);
        }
    });
</script>