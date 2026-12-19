<div class="bg-theme page-header bg-section dark-section">
    <div class="container-fluid px-lg-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-2" data-cursor="-opaque">Privacy Policy</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb mt-4">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="policy-content-section py-5">
    <div class="container-fluid px-lg-5">
        <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white">
            <div class="section-title mb-4">
                <h3 class="wow fadeInUp">Privacy Policy</h3>
                <h2 class="text-anime-style-2 mb-3" data-cursor="-opaque" style="font-size: 2.2rem; font-weight: 600;">Your Privacy is <span>Our Priority</span></h2>
                <p class="text-muted">Last Updated: June 2026</p>
            </div>

            <div class="policy-body" style="font-size: 17px; color: #555; line-height: 1.8;">
                <p>At <strong>Kiara Battery Clinic</strong>, we are committed to safeguarding the privacy of our website visitors and clients. This Privacy Policy details the types of personal data we collect, how we process it, and the security measures we employ to protect it when you browse our site or hire our doorstep battery, UPS, and solar services.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">1. Information We Collect</h4>
                <p>To provide you with prompt doorstep services and responses to your enquiries, we may collect the following information:</p>
                <ul class="ps-4 mb-4" style="list-style-type: disc;">
                    <li class="mb-2"><strong>Personal Contact Details:</strong> Full Name, Email Address, and Phone/WhatsApp Number.</li>
                    <li class="mb-2"><strong>Location/Address:</strong> Necessary details for our mobile service vans to navigate to your doorstep (e.g., Coimbatore, Ooty, Pollachi, Tiruppur, Kotagiri).</li>
                    <li class="mb-2"><strong>Vehicle & Equipment Details:</strong> Brand and specifications of your vehicle, home UPS, inverter, or solar panels to ensure correct battery replacement recommendation.</li>
                    <li class="mb-2"><strong>Enquiry Information:</strong> Specific messages or feedback you submit via our online forms.</li>
                </ul>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">2. How We Use Your Information</h4>
                <p>The details we collect are utilized solely to facilitate our core business operations:</p>
                <ul class="ps-4 mb-4" style="list-style-type: disc;">
                    <li class="mb-2">Dispatching technicians for emergency roadside assistance or doorstep installations.</li>
                    <li class="mb-2">Providing pricing quotes for new batteries, solar system configurations, or industrial UPS maintenance AMC.</li>
                    <li class="mb-2">Managing customer support requests and processing invoices.</li>
                    <li class="mb-2">Improving our website features, navigation, and overall user experience.</li>
                </ul>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">3. Data Security and Protection</h4>
                <p>We enforce strict physical and electronic security protocols to keep your personal data secure. Access to your delivery location and contact number is restricted only to authorized Kiara Battery Clinic staff and technicians scheduled to complete your service.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">4. Information Sharing and Disclosure</h4>
                <p>Kiara Battery Clinic strictly adheres to a zero-spam policy. We do not sell, trade, or transfer your personally identifiable information to third parties. We may share essential details with authorized manufacturer representatives (such as Amaron, Exide, Luminous) solely when facilitating official warranty registration or claims on your behalf.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">5. Cookies and Web Analytics</h4>
                <p>Our website utilizes standard web cookies to evaluate site traffic and user behavior patterns. Cookies help us understand which services (such as car battery replacement or solar panel setups) are in highest demand, allowing us to provide better content and service response times. You can disable cookies in your browser settings if you prefer.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">6. Contact and Support</h4>
                <p>If you have any questions or concerns regarding our privacy practices, please reach out to us:</p>
                <div class="p-3 bg-light rounded-3 mt-3 border-start border-4 border-danger" style="border-left-color: var(--accent-color) !important;">
                    <ul class="list-unstyled mb-0 ps-2">
                        <li class="mb-2"><strong>Address:</strong> <?php echo site_info('address'); ?></li>
                        <li class="mb-2"><strong>Email:</strong> <a href="mailto:<?php echo site_info('email'); ?>" class="text-danger" style="color: var(--accent-color) !important;"><?php echo site_info('email'); ?></a></li>
                        <li><strong>Phone:</strong> <a href="tel:<?php echo site_info('phone_tel'); ?>" class="text-danger" style="color: var(--accent-color) !important;"><?php echo site_info('phone'); ?></a> (Monday to Saturday, 9AM to 10PM)</li>
                    </ul>
                </div>
            </div>
        </div>

        <?php 
            if (!isset($faqList) || empty($faqList)) {
                $CI =& get_instance();
                if (isset($CI->webmodel)) {
                    $faqList = $CI->webmodel->getFaqsByPage('privacy_policy');
                }
            }
        ?>
        <?php if (!empty($faqList)): ?>
            <div class="faq-policy-section mt-5">
                <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white">
                    <div class="section-title mb-4">
                        <h3 class="wow fadeInUp" style="color: var(--accent-color);">Frequently Asked Questions</h3>
                        <h2 class="text-anime-style-2 mb-3" data-cursor="-opaque" style="font-size: 2rem; font-weight: 600;">Privacy Policy <span>FAQ</span></h2>
                    </div>
                    <div class="faq-accordion" id="policyAccordion">
                        <?php foreach ($faqList as $index => $faq): ?>
                            <?php 
                                $isFirst = ($index === 0);
                                $delay = number_format($index * 0.2, 1);
                                $qNum = 'Q' . ($index + 1) . '. ';
                                $titleText = htmlspecialchars($faq->title);
                                if (stripos($titleText, 'Q') !== 0) {
                                    $titleText = $qNum . $titleText;
                                }
                            ?>
                            <div class="accordion-item border rounded-3 mb-3 p-2 wow fadeInUp" data-wow-delay="<?php echo $delay; ?>s">
                                <h2 class="accordion-header" id="headingPolicy<?php echo $faq->id; ?>">
                                    <button class="accordion-button fw-bold text-dark fs-5 <?php echo $isFirst ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePolicy<?php echo $faq->id; ?>" aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>" aria-controls="collapsePolicy<?php echo $faq->id; ?>">
                                        <?php echo $titleText; ?>
                                    </button>
                                </h2>
                                <div id="collapsePolicy<?php echo $faq->id; ?>" class="accordion-collapse collapse <?php echo $isFirst ? 'show' : ''; ?>" aria-labelledby="headingPolicy<?php echo $faq->id; ?>" data-bs-parent="#policyAccordion">
                                    <div class="accordion-body text-secondary fs-6" style="line-height: 1.7;">
                                        <p class="mb-0"><?php echo htmlspecialchars($faq->description); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>