<?php include ROOT . '/views/layouts/header.php'; ?>

<div class="wrapper row3">
    <main id="container" class="clear">
        <!-- container body -->
        <!-- ########################################################################################## -->

        <div id="comments" >
            <h4>Delete news #<?= e($id) ?></h4>


            <p>Do you really want to delete this news item and its comments?</p>

            <form method="post">
                <input type="submit" name="submit" value="Delete" />
            </form>
        </div>
        <!-- ########################################################################################## -->
        <!-- / container body -->
        <div class="clear"></div>
    </main>
</div>

<?php include ROOT . '/views/layouts/footer.php'; ?>