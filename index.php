
<?php 
    include "./include/header.inc.php"; 
    
    $avialable_page = ['login','register'];
    if(isset($_GET['page'])){
        // echo $_GET['page'];
        $page = $_GET['page'];
        if(in_array($page,$avialable_page)){
            include './pages'. $page.'.php';
        }else{
            echo "<h2>Page not found</h2>";
        }
    }else{
    echo "<h2>ey kor ban</h2>";
    }
    include "./include/navbar.inc.php"; 
    ?>
    
    <h1>Index</h1><?php
    include "./include/footer.inc.php"; 

?>

</body>

</html>
