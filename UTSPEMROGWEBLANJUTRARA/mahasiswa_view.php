<script>
$(document).ready(function() {

    loadData();

    function loadData() {
        $.ajax({
            url: "<?= base_url('mahasiswa/getData') ?>",
            method: "GET",
            dataType: "json",
            success: function(response) {
                let html = "";

                response.data.forEach(function(row) {
                    html += "<tr>";
                    html += "<td>" + row.id + "</td>";
                    html += "<td>" + row.nama + "</td>";
                    html += "<td>" + row.prodi + "</td>";
                    html += "</tr>";
                });

                $("tbody").html(html);
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                alert("Gagal mengambil data");
            }
        });
    }

    $("#btnSimpan").click(function() {
        let nama = $("#nama").val();
        let prodi = $("#prodi").val();

        $.ajax({
            url: "<?= base_url('mahasiswa/simpan') ?>",
            method: "POST",
            dataType: "json",
            data: {
                nama: nama,
                prodi: prodi
            },
            success: function(res) {
                alert("Data berhasil disimpan");
                loadData();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                alert("Gagal menyimpan data");
            }
        });
    });

});
</script>