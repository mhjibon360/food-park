<script>
    function quickView(id) {
        $.ajax({
            type: "GET",
            url: route("product-quick-view"),
            data: {
                id: id,
            },
            dataType: "html",
            success: function(response) {
                $("#modal_content").html(response);
                const modal = new bootstrap.Modal(
                    document.getElementById("quickViewModal")
                );
                modal.show();
            },
        });
    }
</script>
