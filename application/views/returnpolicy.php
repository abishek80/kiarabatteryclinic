<div class="bg-theme page-header bg-section dark-section">
    <div class="container-fluid px-lg-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-2" data-cursor="-opaque">Return Policy</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb mt-4">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Return Policy</li>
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
                <h3 class="wow fadeInUp">Return Policy</h3>
                <h2 class="text-anime-style-2 mb-3" data-cursor="-opaque" style="font-size: 2.2rem; font-weight: 600;">Product Return and <span>Replacement Guidelines</span></h2>
                <p class="text-muted">Last Updated: June 2026</p>
            </div>

            <div class="policy-body" style="font-size: 17px; color: #555; line-height: 1.8;">
                <p>At <strong>Kiara Battery Clinic</strong>, we strive to ensure you receive only 100% genuine, high-quality, and correctly matched products. However, if you run into any issues with a battery, UPS system, inverter, or solar equipment you purchased from us, our return guidelines are detailed below.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">1. Return and Exchange Period</h4>
                <p>Customers are eligible to request a return or exchange within <strong>7 days</strong> from the date of product delivery or professional installation by our technician.</p>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">2. Eligible Reasons for Returns</h4>
                <p>We accept returns or exchanges under the following conditions:</p>
                <ul class="ps-4 mb-4" style="list-style-type: disc;">
                    <li class="mb-2"><strong>Incorrect Model:</strong> The delivered product does not match the model specified in your order invoice (e.g., incorrect battery capacity or size).</li>
                    <li class="mb-2"><strong>Transit Damage:</strong> The product was physically damaged during transit prior to arrival at your doorstep.</li>
                    <li class="mb-2"><strong>Dead on Arrival (DOA) / Manufacturing Defect:</strong> The battery or equipment fails to operate correctly immediately upon testing by our installing technician.</li>
                </ul>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">3. Non-Returnable Items and Exclusions</h4>
                <p>We cannot accept returns or exchanges in the following circumstances:</p>
                <ul class="ps-4 mb-4" style="list-style-type: disc;">
                    <li class="mb-2">Any product showing signs of customer misuse, physical drops, water exposure, or self-inflicted short circuits.</li>
                    <li class="mb-2">Products that have been installed or serviced by unauthorized third-party mechanics.</li>
                    <li class="mb-2">Batteries with broken warranty seals or missing original manufacturer packaging, barcodes, or serial numbers.</li>
                    <li class="mb-2">Change of mind after the product has been successfully installed and verified as operational.</li>
                </ul>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">4. Return Verification Process</h4>
                <p>Before a return or replacement is approved:</p>
                <ul class="ps-4 mb-4" style="list-style-type: disc;">
                    <li class="mb-2">Our technical team will inspect the item. For automotive batteries, we will perform a digital health check to verify any internal cell defects.</li>
                    <li class="mb-2">You must present the original purchase invoice and the manufacturer's warranty card issued at the time of installation.</li>
                </ul>

                <h4 class="mt-4 pt-3 fw-bold text-dark h5 mb-3">5. How to Request a Return</h4>
                <p>To initiate a request, please contact our support team:</p>
                <ul class="ps-4 mb-4" style="list-style-type: none;">
                    <li class="mb-2"><strong>Phone/WhatsApp:</strong> <a href="tel:<?php echo site_info('phone_tel'); ?>" class="text-danger" style="color: var(--accent-color) !important;"><?php echo site_info('phone'); ?></a> (Monday to Saturday, 9AM to 10PM)</li>
                    <li class="mb-2"><strong>Email:</strong> <a href="mailto:<?php echo site_info('email'); ?>" class="text-danger" style="color: var(--accent-color) !important;"><?php echo site_info('email'); ?></a></li>
                    <li class="mb-2">Alternatively, visit our main clinic: <strong><?php echo site_info('address'); ?></strong></li>
                </ul>
            </div>
        </div>

        <?php 
            if (!isset($faqList) || empty($faqList)) {
                $CI =& get_instance();
                if (isset($CI->webmodel)) {
                    $faqList = $CI->webmodel->getFaqsByPage('return_policy');
                }
            }
        ?>
        <?php if (!empty($faqList)): ?>
            <div class="faq-policy-section mt-5">
                <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white">
                    <div class="section-title mb-4">
                        <h3 class="wow fadeInUp" style="color: var(--accent-color);">Frequently Asked Questions</h3>
                        <h2 class="text-anime-style-2 mb-3" data-cursor="-opaque" style="font-size: 2rem; font-weight: 600;">Return Policy <span>FAQ</span></h2>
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