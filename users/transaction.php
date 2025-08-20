<?php require "../includes/header.php"; ?>
<?php require "../config/config.php"; ?>
<?php 

if (!isset($_SESSION['username'])) {
    echo "<script> window.location.href='".APPURL."'; </script>";
    exit;
}

// Always use logged-in user id
$id = $_SESSION['user_id'];

// Fetch orders safely with prepared statement
$select = $conn->prepare("SELECT * FROM orders WHERE user_id = :id");
$select->execute([':id' => $id]);
$data = $select->fetchAll(PDO::FETCH_OBJ);




?>
    <div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="background-image: url('<?php echo APPURL; ?>/assets/img/bg-header.jpg');">
                <div class="container">
                    <h1 class="pt-5">
                        Your Transactions
                    </h1>
                    <p class="lead">
                        Save time and leave the groceries to us.
                    </p>
                </div>
            </div>
        </div>

        <section id="cart">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="5%"></th>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Total Price in USD</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($data) > 0) : ?>
                                        <?php foreach($data as $order) : ?> 
                                            <tr>
                                                <td><?php echo $order->id; ?></td>
                                                <td>
                                                    <?php echo $order->name; ?>
                                                </td>
                                                <td>
                                                <?php echo $order->created_at; ?>
                                                </td>
                                                <td>
                                                <?php echo $order->price; ?>
                                                </td>
                                                <td>
                                                <?php echo $order->status; ?>
                                                </td>
                                                
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <div class="alert alert-success bg-success text-white text-center">
                                            there are no orders yet
                                        </div>    
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                      
                    </div>
                </div>
            </div>
        </section>

       
    </div>
<?php require "../includes/footer.php"; ?>
