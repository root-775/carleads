<?php include_once('incudes/helper.php'); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Car Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .form-div .col-sm-12 {
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

    <div>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?=WEBSITE_URL?>index.php">Car Leads</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="<?=WEBSITE_URL?>index.php">Home</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container mt-5">
            <form action="db.php" method="post" id="carForm">
            <div class="card m-auto w-auto">
                <div class="card-header">
                    <h3>Tell us your preferred car type</h3>
                    <p>Choose one or more options (Hatchback / Sedan / SUV) and submit your details.</p>
                </div>
                <div class="card-body">
                    
                    <div class="row form-div">
                        <div class="col-sm-12">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-6">
                                    <label for="inputName" class="col-form-label">Enter your name</label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" name="name" id="inputName" class="form-control">
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-6">
                                    <label for="inputPhoneNumber" class="col-form-label">Phone Number</label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" name="phone" id="inputPhoneNumber" class="form-control">
                                    <small class="form-text">10-digit phone number.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-6">
                                    <label for="inputEmalId" class="col-form-label">Email Id</label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="email" name="email" id="inputEmalId" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-6">
                                    <label for="inputAddress" class="col-form-label">Address</label>
                                </div>
                                <div class="col-sm-6">
                                    <textarea name="address" id="inputAddress" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-6">
                                    <label for="inputCarOption" class="col-form-label">Select Car Options</label>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Hatchback" id="hatchback"
                                            name="car_options[]">
                                        <label class="form-check-label" for="hatchback">
                                            Hatchback
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Sedan" id="sedan"
                                            name="car_options[]">
                                        <label class="form-check-label" for="sedan">
                                            Sedan
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="SUV" id="SUV"
                                            name="car_options[]">
                                        <label class="form-check-label" for="SUV">
                                            SUV
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-12 d-none" id="validation-error">
                            <div class="alert" role="alert">
                                
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
            </form>

        </div>
    </div>




    <div class="footer mt-5">
        <footer class="border-top py-3 text-center">
            <div class=""> 
                <span class="ml-4 text-body-secondary">© <?=date('Y')?> Company, Inc</span> 
            </div>
            
        </footer>
    </div>

    <script>
        var site_url = '<?=WEBSITE_URL; ?>';
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="<?=WEBSITE_URL?>js/main.js"></script>


</body>

</html>