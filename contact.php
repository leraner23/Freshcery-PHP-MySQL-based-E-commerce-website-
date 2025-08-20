<?php require "includes/header.php"; ?>
    <div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="background-image: url('assets/img/bg-header.jpg');">
                <div class="container">
                    <h1 class="pt-5">
                        Contact
                    </h1>
                    <p class="lead">
                        Don't Hesitate to Contact Us.
                    </p>
                </div>
            </div>
        </div>

        <section class="pb-0">
            <div class="contact1 mb-5">
                <div class="container">
                    <div class="row mt-3">
                        <div class="col-lg-7">
                            <div class="contact-wrapper">
                                <h3 class="title font-weight-normal mt-0 text-left">Send Us a Message</h3>
                              <form id="contactForm" onsubmit="showMessage(event)" data-aos="fade-left" data-aos-duration="1200">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" name="fullname" type="text" placeholder="Full Name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input class="form-control" name="email" type="email" placeholder="Email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form-control" name="message" rows="3" placeholder="Message" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 text-right">
                                        <button type="submit" class="btn btn-lg btn-primary mb-5">Send</button>
                                    </div>
                                </div>
                            </form>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="detail-wrapper p-5 bg-primary">
                                <h3 class="font-weight-normal mb-3 text-light">
                                    Freshcery Headquarter
                                </h3>

                                <p class="text-light">
                                    <br>
                                    Nepal<br>
                                    
                                    
                                </p>

                                <p class="text-light">
                                    <i class="fas fa-phone"></i> +977-6482742<br>
                                    <i class="fas fa-envelope"></i> shin234saru@gmail.com
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
// this iframe contains the google map for your locality , enter your own googlr map link 
            <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen></iframe> -->
        </section>
    </div>
<?php require "includes/footer.php"; ?>

<script>
function showMessage(event) {
    event.preventDefault(); 
    alert("✅ Message has been sent to dev!");

     document.getElementById("contactForm").reset();
}
</script>