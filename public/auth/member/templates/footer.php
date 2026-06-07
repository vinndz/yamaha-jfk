<?php
@session_start();
//require "../../../../app/function.php";
isLoggedInPublic();     
?>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo baseJsPublic; ?>/jquery-3.6.0.js"></script>
    <script src="<?php echo baseJsPublic; ?>/bootstrap.min.js"></script>

    <!-- yozze custom JavaScript-->
    <script src="<?php echo baseJsPublic; ?>/customGlobal.js?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseJsPublic) . "/customGlobal.js"); ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo baseVendorPublic; ?>/jquery-easing/jquery.easing.min.js"></script>

    <!-- Page level plugins -->
    <script src="<?php echo baseVendorPublic; ?>/chart.js/Chart.js"></script>
    <script src="<?php echo baseVendorPublic; ?>/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo baseVendorPublic; ?>/datatables/dataTables.bootstrap4.min.js"></script>


</body>

</html>