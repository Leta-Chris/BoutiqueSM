-
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>The Providence Store</title>
    <link rel="shortcut icon" href="img/favicon.ico">
    <!-- Bootstrap 4.5 CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700&display=swap" rel="stylesheet">
</head>

<body>
            <!-- Nav -->
            <nav class="navbar navbar-expand-md navbar-light bg-dark fixed-top" id="">
                <a href="#"><i class="fas fa-anchor text-warning fa-2x"></i></a>
                <button type="button" class="navbar-toggler bg-light" data-toggle="collapse" data-target="#nav">
                <span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse justify-content-between" id="nav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-light font-weight-bold text-uppercase px-3" href="#">Home</a
                >
                </li>
                <li class="nav-item">
                <a
                 class="nav-link text-light font-weight-bold text-uppercase px-3"
                  href="#skill"
                  >Skills</a
                >
                </li>
                <li class="nav-item dropdown">
                <a
                 class="nav-link text-light font-weight-bold text-uppercase px-3 dropdown-toggle" data-toggle="dropdown"
                  href="#"
                  >Project</a
                >
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#">Project 1</a>
                        <a class="dropdown-item" href="#">Project 2</a>
                        <a class="dropdown-item" href="#">Project 3</a>
                        <a class="dropdown-item" href="#">Project 4</a>
                </div>
                </li>
                <li class="nav-item">
                <a class="nav-link text-light font-weight-bold text-uppercase px-3" href="#" id="pp">Team</a
                >
                </li>
                <li class="nav-item">
                <a
                 class="nav-link text-light font-weight-bold text-uppercase px-3"
                  href="#contact"
                  >Contact</a
                >
                </li>
                </ul>
                <form class="form-inline ml-3">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search">
                    <div class="input-group-append">
                        <button type="button" class="btn bg-light">
                            <i class="fas fa-search text-muted"></i></button>
                    </div>
                    </div>
                </form>
                </div>
            </nav>
            <!-- Fin nav -->

            <!-- BANNER -->
            <section>
                <div class="container-fluid">
                <div class="row bg-secondary justify-content-center align-items-center" 
                style="height: 90vh;">
                <div class="col-sm-10 text-center">
                <h1 class="display-2 text-capitalize text-warning">The Providence Store</h1>
                <h2 class="font-weight-light font-italic text-light">
                    Lorem ipsum dolor sit amet, consectetur 
                    adipisicing elit. Beatae.
                </h2>
                <a href="#" class="btn btn-warning btn-lg px-4 m-2">Contact Us</a>
                <a href="#" class="btn btn-danger btn-lg px-4 m-2">Join us</a>
                </div>
                </div>
                </div>
            </section>
            <!-- FIN BANNER-->

            <!-- Skills -->
            <section class="bg-light p-5" id="skill">
                <div class="container-fluid">
                    <div class="row mb-5">
                        <div class="col text-center">
                            <h1 class="text-warning display-2">Skills</h1>
                            <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus rem nobis velit! Impedit et vero repudiandae.</p>
                        </div>
                    </div>
                    <!--fin du titre-->
                    <div class="row text-center">
                        <div class="col-lg-4 col-sm-10 mx-auto mb-5">
                            <i class="fas fa-desktop text-warning fa-5x mb-3"></i>
                            <h1 class="text-secondary">Developpement</h1>
                            <p class="text-muted my-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus tempora sed deleniti?</p>
                            <a href="#" class="btn btn-outline-warning">Learn more</a>
                        </div>
                        <div class="col-lg-4 col-sm-10 mx-auto mb-5 ">
                            <i class="fas fa-edit text-warning fa-5x mb-3"></i>
                            <h1 class="text-secondary">Design</h1>
                            <p class="text-muted my-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus tempora sed deleniti?</p>
                            <a href="#" class="btn btn-outline-warning">Learn more</a>
                        </div>
                        <div class="col-lg-4 col-sm-10 mx-auto mb-5">
                            <i class="fas fa-cogs text-warning fa-5x mb-3"></i>
                            <h1 class="text-secondary">Creativity</h1>
                            <p class="text-muted my-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus tempora sed deleniti?</p>
                            <a href="#" class="btn btn-outline-warning">Learn more</a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- FIN Skills-->

            <!-- PROJECT -->
            <section class="p-5">
                <div class="container-fluid">
                    <div class="row mb-5">
                        <div class="col text-center">
                            <h1 class="text-warning display-2">Projects</h1>
                            <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus rem nobis velit! Impedit et vero repudiandae.</p>
                        </div>
                    </div>
                    <!--fin du titre-->
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <img src="img/code.jpg" class="img-thumbnail">
                            <h2 class="my-3 text-warning">Project 1</h2>
                            <p class="text-muted">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Omnis iste quisquam ratione!</p>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <img src="img/1.jpg" class="img-thumbnail">
                            <h2 class="my-3 text-warning">project 2</h2>
                            <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Error voluptates nemo labore.</p>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <img src="img/2.jpg" class="img-thumbnail">
                            <h2 class="my-3 text-warning">Project 3</h2>
                            <p class="text-muted">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Enim nesciunt commodi qui.</p>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <img src="img/3.jpg" class="img-thumbnail">
                            <h2 class="text-warning">Project 4</h2>
                            <p class="text-muted">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Impedit nam eveniet dolorum?</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- FIN PROJECT -->

            <!-- TEAM -->
            <section class="p-sm-5 p-2 bg-secondary" id="team">
                <div class="container-fluid">
                    <div class="row mb-5">
                        <div class="col text-center">
                            <h1 class="text-warning display-2">Teams</h1>
                            <p class="lead text-light">Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus rem nobis velit! Impedit et vero repudiandae.</p>
                        </div>
                    </div>
                    <!--fin du titre-->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <img src="img/carousel/geek.JPG" class="card-img-top" />
                                <div class="card-body">
                                    <div class="card-title">
                                        <h3>geek</h3>
                                    </div>
                                    <div class="card-subtitle">
                                        <p class="text-muted">Lorem ipsum dolor sit amet.</p>
                                    </div>
                                    <div class="text-right">
                                        <a href="#"><i class="fab  fa-facebook fa-2x mx-2 text-primary" ></i></a>
                                        <a href="#"><i class="fab  fa-twitter fa-2x mx-2 text-info"></i></a>
                                        <a href="#"><i class="fab  fa-youtube fa-2x mx-2 text-danger"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <img src="img/carousel/vino.JPG" class="card-img-top" />
                                <div class="card-body">
                                    <div class="card-title">
                                        <h3>Vinoncle</h3>
                                    </div>
                                    <div class="card-subtitle">
                                        <p class="text-muted">Lorem ipsum dolor sit amet.</p>
                                    </div>
                                    <div class="text-right">
                                        <a href="#"><i class="fab  fa-facebook fa-2x mx-2 text-primary" ></i></a>
                                        <a href="#"><i class="fab  fa-twitter fa-2x mx-2 text-info"></i></a>
                                        <a href="#"><i class="fab  fa-youtube fa-2x mx-2 text-danger"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <img src="img/carousel/wata.JPG" class="card-img-top" />
                                <div class="card-body">
                                    <div class="card-title">
                                        <h3>Heritier</h3>
                                    </div>
                                    <div class="card-subtitle">
                                        <p class="text-muted">Lorem ipsum dolor sit amet.</p>
                                    </div>
                                    <div class="text-right">
                                        <a href="#"><i class="fab  fa-facebook fa-2x mx-2 text-primary" ></i></a>
                                        <a href="#"><i class="fab  fa-twitter fa-2x mx-2 text-info"></i></a>
                                        <a href="#"><i class="fab  fa-youtube fa-2x mx-2 text-danger"></i></a>
                                        <a href="#"><i class="fab fa-whatsapp fa-2x mx-2 text-light bg-success"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- FIN TEAM -->


            <!-- PROGRESS -->
            <section class="p-5">
                <div class="row mb-5">
                    <div class="col text-center">
                        <h1 class="text-warning display-2">Progress</h1>
                        <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus rem nobis velit! Impedit et vero repudiandae.</p>
                    </div>
                </div>
                <!--fin du titre-->
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-sm-10 text-secondary">
                        <h2>HTML</h2>
                        <div class="progress bg-secondary mb-3">
                            <div class="progress-bar" style="width: 60%;">
                                60%
                            </div>
                        </div>
                        <h2>CSS</h2>
                        <div class="progress bg-secondary mb-3">
                            <div class="progress-bar bg-danger" style="width: 70%;">
                                70%
                            </div>
                        </div>
                        <h2>JavaScript</h2>
                        <div class="progress bg-secondary  mb-3">
                            <div class="progress-bar bg-warning" style="width: 75%;">
                                75%
                            </div>
                        </div>
                        <h2>Bootstrap</h2>
                        <div class="progress bg-secondary mb-3">
                            <div class="progress-bar bg-success" style="width: 90%;">
                                90%
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- FIN PROGRESS -->

            <!-- CONTACT -->
            <section id="contact">
                <div class="p-5">
                    <div class="container-fluid">
                        <div class="row mb-5">
                            <div class="col text-center">
                                <h1 class="text-warning display-2">Contact</h1>
                                <p class="lead text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus rem nobis velit! Impedit et vero repudiandae.</p>
                            </div>
                        </div>
                        <!--fin du titre-->
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-8 col-sm-10">
                            <div class="text-center text-secondary">
                                <h2>Got a question?</h2>
                                <p>stay tuned</p>
                            </div>

                            <form class="text-muted">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email">
                                </div>
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea class="form-control" id="message" rows="5"></textarea>
                                </div>
                                <button class="btn btn-outline-warning btn-block" type="submit">Submit Question</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            <!--FIN CONTACT-->

            <!--bouton scroll haut-->
            <div id="exa" class="p-3 m-3">
                <input type="button" class="btn btn-primary " id="button" value="Go ↑">
            </div>
            <!--fin bouton scroll haut-->



            <!-- Start Footer -->
            <footer class="bg-dark">
                <div class="container">
                    <div class="row">
                        <div class="col text-center">
                            <h1 class="text-white text-capitalize font-weight-light p-3">The Providence Company</h1>
                            <h3 class="text-light font-weight-light font-italic mb-3">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Esse, earum.
                            </h3>
                            <div class="py-2">
                                <a href="#"><i class="fab fa-facebook fa-2x text-primary mx-3"></i></a>
                                <a href="#"><i class="fab fa-twitter fa-2x text-info mx-3"></i></a>
                                <a href="#"><i class="fab fa-youtube fa-2x text-danger mx-3"></i></a>
                                <a href="#"><i class="fab fa-whatsapp fa-2x text-success mx-3"></i></a>
                                <a href="#"><i class="fab fa-google-plus fa-2x text-danger mx-3"></i></a>
                            </div>
                            <p class="text-light py-4 m-0">&copy;Copyright 2021 - by Nelexa's Soft-Mind</p>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- End Footer -->


            <!-- Start Socket -->

            <!-- End Socket -->



            <!-- Script Source Files -->

            <!-- jQuery -->
            <script src="js/jquery-3.5.1.min.js"></script>
            <script src="js/script.js"></script>
            <!-- Bootstrap 4.5 JS -->
            <script src="js/bootstrap.min.js"></script>
            <!-- Popper JS -->
            <script src="js/popper.min.js"></script>
            <!-- Font Awesome -->
            <script src="js/all.min.js"></script>

            <!-- End Script Source Files -->
</body>

</html>