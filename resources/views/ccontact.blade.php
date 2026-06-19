@extends('layouts.app')

@section('content')

    <div class="space100"></div>
    <div class="space50"></div>

    <div class="wrapper inverse-text" style="background: linear-gradient(135deg, #5b0000 0%, #8b0000 100%);">
      <div class="container inner">
        <div class="row">
          <div class="col-lg-8 offset-lg-2 text-center">
            
            <h2 class="title-dark-red mb-20" style="color: #ffffff; font-weight: bold; font-size: 2.5rem;">Contact Us</h2>
            <p class="dislay-3" style="font-size: 1.2rem; font-weight: semi-bold; color: #D4AF37;">Whether you’re a prospective student, an industry partner, on an alumni, we’re here to connect</p>

          </div>
        </div>
      </div>
    </div>


    <!-- /.wrapper -->
    <div class="wrapper light-wrapper">
      <div class="container inner">
        <h2 class="section-title" style="color: #800000 ; font-weight: bold; font-size: 2rem;">Send a Message</h2>
    
        <div class="space40"></div>
        <div class="row">
          <div class="col-lg-7">
            <form id="contact-form" class="fields-white" method="post" action="contact/contact.php">
              <div class="messages"></div>
              <div class="controls">
                <div class="form-row">
                  <div class="col-lg-12 col-xl-6">
                    <div class="form-group">
                      <input id="form_name" type="text" name="name" class="form-control" placeholder="Full Name *" required="required" data-error="Full Name is required." >
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                    <div class="col-lg-12 col-xl-6">
                      <div class="form-group">
                        <input id="form_email" type="email" name="email" class="form-control" placeholder="Email *" required="required" data-error="Valid email is required.">
                        <div class="help-block with-errors"></div>
                      </div>
                    </div>
                </div>
                <div class="form-row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <input id="form_inquiry_type" type="text" name="inquiry_type" class="form-control" placeholder="Inquiry Type *" required="required" data-error="Inquiry type is required.">
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-lg-12 col-xl-6">
               
                  </div>
                </div>
                <div class="form-row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <textarea id="form_message" name="message" class="form-control" placeholder="Message *" rows="4" required="required" data-error="Message is required."></textarea>
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <input type="submit" class="btn btn-send" style= "background: #800000;" value="Send message ">
                  </div>
                </div>
                <div class="form-row">
                  <div class="col-md-12">
                    <p class="text-muted"><strong>*</strong> These fields are required.</p>
                  </div>
                </div>
              </div>
            </form>
            <!-- /form -->
          </div>
          <!--/column -->
          <div class="space30 d-none d-md-block d-lg-none"></div>
          
          <div class="col-lg-4 offset-lg-1">
            
            <div class="d-flex flex-row">
              <div>
                <div class="fs-34 mr-25"> <i class="icofont-location-pin" style= "color: #800000;"></i> </div>
              </div>
              <div>
                <h6 class="mb-5">STUDY PROGRAM ADDRESS</h6>
                <address>Jakarta International Tower <br class="d-none d-md-block" />Jl. Letjen S Parman 1AA Slipi, Jakarta Barat 11480 </address>
              </div>
            </div>
            <div class="d-flex flex-row">
              <div>
                <div class="fs-34 mr-25"> <i class="icofont-telephone" style= "color: #800000;"></i> </div>
              </div>
              <div>
                <h6 class="mb-5">TELEPHONE</h6>
                <p>Phone       : +62-2150-8657-85 <br class="d-none d-md-block" />Whatsapp : +62-8111-9167-363</p>
              </div>
            </div>


          </div>
          <!--/column -->
        </div>
        <!--/.row -->
      </div>
      <!-- /.container -->
    </div>

    <div class="google-map">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6219519849906!2d106.79606079999999!3d-6.1813268!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f794d0acf78d%3A0xf99833f48e354f76!2sUniversity%20of%20Jakarta%20International!5e0!3m2!1sen!2sid!4v1775994909318!5m2!1sen!2sid" style="width:100%; height: 500px; border:0" allowfullscreen></iframe>
    </div>


    <div class="wrapper white-wrapper">
      <div class="container inner">
     
      </div>
    </div>
    

@endsection