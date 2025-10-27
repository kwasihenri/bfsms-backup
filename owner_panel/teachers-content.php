<div class="teachers-box">
    <div class="search-box">
        <form class="d-flex align-items-center">
            <div id="oranbyte-google-translator" class="me-2"
                data-default-lang="en"
                data-lang-root-style="code-flag"
                data-lang-list-style="code-flag"></div>
            <input class="form-control me-2" type="search" placeholder="Search" id="search-teacher" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>
    <div class="teacher-list">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">Sr_NO</th>
                    <th scope="col">NAME</th>
                    <th scope="col">Gender</th>
                    <th scope="col">MORE DETAILS</th>
                </tr>
            </thead>
            <tbody id="tb">

            </tbody>
        </table>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        function load_table() {
            $.ajax({
                url: "fetch-data/fetch-teachers.php",
                method: "POST",
                success: function(data) {
                    $("#tb").html(data);
                }
            });
        }
        load_table();

        $("#search-teacher").on("keyup", function() {
            var search = $(this).val();
            $.ajax({
                url: "fetch-data/search-teacher.php",
                type: "POST",
                data: {
                    search: search
                },
                success: function(data) {
                    $("#tb").html(data);
                }
            });
        });


    });
</script>