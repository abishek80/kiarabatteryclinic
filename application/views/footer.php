    <footer class="main-footer bg-section dark-section">
        <div class="container-fluid px-lg-5">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="about-footer">
                        <div class="footer-logo">
                            <img src="<?php echo base_url(); ?>themes/images/footer-logo.png" width="250" height="68" style="width: 250px; height: auto;" alt="Kiara Battery Clinic Logo">
                        </div>

                        <div class="about-footer-content">
                            <p class="fs-6">Coimbatore's trusted battery & power solutions provider with 6+ years of experience. We specialize in bike batteries, car batteries, home UPS, industrial UPS, inverter service and solar panel installation - with doorstep service (Monday to Saturday, 9AM to 10PM) across Coimbatore, Ooty, Pollachi, Tiruppur and Kotagiri.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-5">
                    <div class="footer-links">
                        <h3>Quick Link</h3>
                        <ul>
                            <li><a href="<?php echo base_url(); ?>about-us">About Us</a></li>
                            <li><a href="<?php echo base_url(); ?>services">Services</a></li>
                            <li><a href="<?php echo base_url(); ?>testimonials">Testimonial</a></li>
                            <li><a href="<?php echo base_url(); ?>gallery">Gallery</a></li>
                            <li><a href="<?php echo base_url(); ?>contact-us">Contact Us</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-5">
                    <div class="footer-links">
                        <h3>Other Link</h3>
                        <ul>
                            <li><a href="<?php echo base_url(); ?>refund-policy">Refund Policy</a></li>
                            <li><a href="<?php echo base_url(); ?>return-policy">Return Policy</a></li>
                            <li><a href="<?php echo base_url(); ?>privacy-policy">Privacy Policy</a></li>
                            <li><a href="<?php echo base_url(); ?>terms-and-conditions">Terms and Conditions</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-7">
                    <div class="footer-links">
                        <h3>Contact Us</h3>
                        <div class="footer-contact-item">
                            <div class="icon-box map">
                                <img src="<?php echo base_url(); ?>themes/images/icon-location.svg" width="20" height="20" style="filter: brightness(0) invert(1);" alt="Kiara Battery Clinic shop address Coimbatore">
                            </div>
                            <div class="footer-contact-content">
                                <p><a href="<?php echo site_info('map_link'); ?>" target="_blank" rel="noopener"><?php echo site_info('address'); ?></a></p>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="icon-box">
                                <img src="<?php echo base_url(); ?>themes/images/icon-mail.svg" width="20" height="20" style="filter: brightness(0) invert(1);" alt="Email Kiara Battery Clinic">
                            </div>
                            <div class="footer-contact-content">
                                <p><a href="mailto:<?php echo site_info('email'); ?>"><?php echo site_info('email'); ?></a></p>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="icon-box">
                                <img src="<?php echo base_url(); ?>themes/images/icon-phone.svg" width="20" height="20" style="filter: brightness(0) invert(1);" alt="Call Kiara Battery Clinic Monday to Saturday 9AM to 10PM">
                            </div>
                            <div class="footer-contact-content">
                                <p><a href="tel:<?php echo site_info('phone_tel'); ?>"><?php echo site_info('phone'); ?></a> &nbsp;|&nbsp; <a href="<?php echo site_info('whatsapp_link'); ?>" target="_blank" rel="noopener">WhatsApp</a></p>
                                <p><small>Monday to Saturday, 9AM to 10PM</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="footer-copyright">
                        <div class="footer-copyright-text">
                            <p class="fs-6">Copyright &copy; <?php echo date('Y'); ?> Kiara Battery Clinic. All Rights Reserved | Battery Shop in Coimbatore</p>
                        </div>
                        <div class="footer-copyright-right">
                            <div class="footer-developer-text">
                                <p class="fs-6 mb-0">Developed By <a href="https://abishek80.github.io/portfolio.github.io/" class="text-white text-decoration-none fw-bold" target="_blank" rel="noopener">Antony Abishek</a></p>
                            </div>
                            <div class="footer-social-links">
                                <ul>
                                    <?php if (site_info('whatsapp_link') !== '') { ?><li><a href="<?php echo site_info('whatsapp_link'); ?>" target="_blank" rel="noopener" aria-label="WhatsApp Kiara Battery Clinic"><i class="fa-brands fa-whatsapp"></i></a></li><?php } ?>
                                    <?php if (site_info('instagram_link') !== '') { ?><li><a href="<?php echo site_info('instagram_link'); ?>" target="_blank" rel="noopener" aria-label="Instagram Kiara Battery Clinic"><i class="fa-brands fa-instagram"></i></a></li><?php } ?>
                                    <?php if (site_info('facebook_link') !== '') { ?><li><a href="<?php echo site_info('facebook_link'); ?>" target="_blank" rel="noopener" aria-label="Facebook Kiara Battery Clinic"><i class="fa-brands fa-facebook-f"></i></a></li><?php } ?>
                                    <?php if (site_info('youtube_link') !== '') { ?><li><a href="<?php echo site_info('youtube_link'); ?>" target="_blank" rel="noopener" aria-label="YouTube Kiara Battery Clinic"><i class="fa-brands fa-youtube"></i></a></li><?php } ?>
                                    <?php if (site_info('twitter_link') !== '') { ?><li><a href="<?php echo site_info('twitter_link'); ?>" target="_blank" rel="noopener" aria-label="X (Twitter) Kiara Battery Clinic"><i class="fa-brands fa-x-twitter"></i></a></li><?php } ?>
                                    <?php if (site_info('linkedin_link') !== '') { ?><li><a href="<?php echo site_info('linkedin_link'); ?>" target="_blank" rel="noopener" aria-label="LinkedIn Kiara Battery Clinic"><i class="fa-brands fa-linkedin-in"></i></a></li><?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- FAQ Schema for SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Do you provide doorstep battery service in Coimbatore?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes! We provide doorstep battery service Monday to Saturday, 9AM to 10PM across Coimbatore and nearby areas including Ooty, Pollachi, Tiruppur and Kotagiri."
          }
        },
        {
          "@type": "Question",
          "name": "Which battery brands do you sell?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We stock Amaron, Exide, Okaya, SF Sonic, Luminous, Su-Kam, Microtek and more for bikes, cars, UPS and inverters."
          }
        },
        {
          "@type": "Question",
          "name": "Do you install solar panels in Ooty and Kotagiri?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, we install solar power systems in Ooty, Kotagiri, Coonoor and other areas. We also assist with Tamil Nadu government solar scheme applications."
          }
        },
        {
          "@type": "Question",
          "name": "How quickly will your technician arrive?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For emergency calls within Coimbatore city, our technician typically arrives within 30-60 minutes. Our service hours are Monday to Saturday, 9AM to 10PM."
          }
        }
      ]
    }
    </script>

    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" data-bs-backdrop="static" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 overflow-hidden">
                <div class="modal-body bg-theme p-4">
                    <div class="d-flex mb-4 align-items-center justify-content-between">
                        <h3 class="modal-title fs-4 fw-semibold text-white" id="exampleModalToggleLabel">Get a Free Quote - Battery & UPS Service</h3>
                        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="member-contact-form contact-form">
                        <form id="quoteForm" action="<?php echo base_url('contactFormSave'); ?>" method="POST" data-toggle="validator" class="enquiry-form">
                            <input type="hidden" name="form_source" value="Get a Free Quote (Popup)">
                            <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                            <div class="row">                                
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <input type="text" name="full_name" class="form-control" id="quote-full-name" placeholder="First Name" required data-error="Please enter the first name">
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <input type="text" name="company_name" class="form-control" id="quote-company-name" placeholder="Company Name" required data-error="Please enter the company name">
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <input type="tel" inputmode="tel" maxlength="13" pattern="(\+91|91|0)?[6-9][0-9]{9}" name="phone_number" class="form-control" id="quote-phone" placeholder="Enter Your Phone No." required data-error="Please enter a valid 10-digit mobile number">
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <input type="email" name ="email" class="form-control" id="quote-email" placeholder="Enter Your E-mail" required data-error="Please enter the email address">
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <input type="text" name="city" class="form-control" id="quote-city" placeholder="Your Location" required data-error="Please enter the location">
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-6 px-2 mb-3">
                                    <select name="service_name" class="form-control form-select" id="quote-service" required data-error="Please select the service you need">
                                        <option value="">Select the Service You Need</option>
                                        <?php if (!empty($serviceList)) { foreach ($serviceList as $sItem) { ?>
                                            <option value="<?php echo htmlspecialchars($sItem->service_name); ?>"<?php echo (!empty($serviceName) && $serviceName === $sItem->service_name) ? ' selected' : ''; ?>><?php echo htmlspecialchars($sItem->service_name); ?></option>
                                        <?php } } ?>
                                        <option value="Other / Not Sure">Other / Not Sure</option>
                                    </select>
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="form-group col-md-12 px-2 mb-3">
                                    <textarea name="message" class="form-control" id="quote-message" rows="4" placeholder="Write Message"></textarea>
                                    <div class="help-block with-errors mt-1 ms-1"></div>
                                </div>
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn-default bg-dark"><span>submit message</span></button>
                                    <div class="form-msg"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script defer src="<?php echo base_url(); ?>themes/js/jquery-3.7.1.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/bootstrap.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/validator.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/jquery.slicknav.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/swiper-bundle.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/jquery.waypoints.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/jquery.counterup.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/jquery.magnific-popup.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/SmoothScroll.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/parallaxie.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/gsap.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/magiccursor.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/SplitText.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/ScrollTrigger.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/jquery.mb.YTPlayer.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/wow.min.js"></script>
    <script defer src="<?php echo base_url(); ?>themes/js/function.js?v=20261016"></script>
</body>

</html>