<?php
include './inc/db.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';
?>


<?php include_once './parts/header.php'; ?>
 
    <div class="px-5 bg-body-tertiary rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-5 fw-bold">كالقابض على الجمر</h1>
            <p class="col-md-8 fs-4 mx-auto">
            جزاكم الله خيرا
            </p>
            <h3 id="countdown"></h3>
            <button class="btn btn-primary btn-lg" type="button">Summer ↓ 🙋‍♂️</button> 
        </div>
    </div>
    <!--
        <ul class="list-group list-group-flush">
        <li class="list-group-item">An item</li>
        <li class="list-group-item">A second item</li>
        <li class="list-group-item">A third item</li>
        <li class="list-group-item">A fourth item</li>
        <li class="list-group-item">And a fifth one</li>
    </ul> -->

    <div class="d-flex justify-content-center">
        <div class="col-md-5">
            <form class="my-5 mx-auto" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                <h3>Please fill the form</h3>
                <div class="mb-3">
                    <label for="firstName" class="form-label">Firstname</label>
                    <input type="text" name="firstName" value="<?php echo $firstName ?>" class="form-control" id="firstName">
                    <div class="form-text error"><?php echo $errors['firstNameError'] ?></div>
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">Lastname</label>
                    <input type="text" name="lastName" value="<?php echo $lastName ?>" class="form-control" id="lastName">
                    <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" name="email" value="<?php echo $email ?>" class="form-control" id="email">
                    <div class="form-text error"><?php echo $errors['emailError'] ?></div>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
    

    <!-- Button trigger modal -->
    <div class="d-grid gap-2 col-6 mx-auto my-5">
        <button id="winner" type="button" class="btn btn-primary">
        Click me!
        </button>
    </div>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalLabel">Best Hacker</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php foreach($users as $user): ?>
            <h2 class="display-3 text-center"><?php echo htmlspecialchars($user['firstName']) ?></h2>
        <?php endforeach; ?>
      </div>
      
    </div>
  </div>
</div>


    <!-- <div id="cards" class="row mb-5 pb-5">
        <?php foreach($users as $user): ?>
            <div class="col-sm-6">
                <div class="card my-2 bg-light">
                    <div class="card-body">
                        <div class="card-title">
                            <?php echo htmlspecialchars($user['firstName']) ?>
                        </div>
                        <div class="card-text">
                            <?php echo htmlspecialchars($user['email']) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div> -->

<?php include_once './parts/footer.php'; ?>
