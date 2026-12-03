<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$pageTitle = 'Cardiologist in Chennai | Heart Specialist, Koyambedu';
$metaDescription = 'Consult Dr. Harikrishnan, interventional cardiologist in Koyambedu, Chennai, for heart checkups, angiogram, angioplasty, pacemaker and TAVI. Book now.';
$ogTitle = 'Cardiologist in Chennai | Heart Specialist, Koyambedu';
$ogDescription = 'Consult Dr. Harikrishnan, interventional cardiologist in Koyambedu, Chennai, for heart checkups, angiogram, angioplasty, pacemaker and TAVI. Book now.';
include 'includes/site-paths.php';
include 'includes/header.php';
?>

<main>
    <section id="home" class="hero section-hero">
        <div class="container hero-grid">
            <div class="hero-copy fade-in">
                <span class="eyebrow">Premium Cardiology Care</span>
                <h1>Cardiologist & Heart Specialist in Chennai</h1>
                <p class="hero-subtitle">Trusted heart care from an experienced cardiologist in Koyambedu, combining advanced cardiac treatments with calm, personal guidance.</p>
                <div class="hero-highlights">
                    <span>20+ Years Experience</span>
                    <span>Modern Cardiac Procedures</span>
                    <span>Patient Focused Care</span>
                </div>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#appointment">Book Appointment</a>
                    <a class="btn btn-outline" href="tel:+919840169159">Call Now</a>
                </div>
            </div>
            <div class="hero-visual fade-in">
                <div class="doctor-card">
                    <img src="assets/images/doctor.png" alt="Dr. Harikrishnan cardiologist" class="doctor-image">
                    <div class="experience-badge">
                        <strong>20+</strong>
                        <span>Years of trusted cardiac care</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">About Doctor</span>
                <h2>Meet Dr. Harikrishnan</h2>
                <p>Dr. Harikrishnan Parthasarathy (MBBS, MD (Gen. Med.), FRCP, CCST, FSCAI; Reg. No. 56933) is an interventional cardiologist with 20+ years of experience. Dr. Harikrishnan consults at Shri Krishnasai Clinic, Koyambedu, and performs interventional procedures at Apollo Speciality Hospitals, Vanagaram, Chennai.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card fade-in">
                    <span class="card-icon">20+</span>
                    <h3>Years Experience</h3>
                    <p>Dedicated cardiac care backed by decades of clinical expertise.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">5+</span>
                    <h3>Awards & Recognitions</h3>
                    <p>Recognized commitment to patient care, clinical excellence, and service.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">1000+</span>
                    <h3>Patients</h3>
                    <p>Trusted by thousands of patients for dependable heart care.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">AT</span>
                    <h3>Advanced Treatments</h3>
                    <p>Modern treatment pathways for complex and routine cardiac conditions.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="treatments" class="section section-soft">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Treatments &amp; Services</span>
                <h2>Comprehensive Heart Care Services</h2>
                <p>Complete cardiology support from diagnosis to advanced cardiac treatment.</p>
            </div>
            <div class="treatment-grid">
                <?php
                $services = [
                    [
                        'title' => 'Coronary Angiogram',
                        'description' => 'X-ray imaging to look for blockages in the coronary arteries.',
                        'url' => 'https://drharikrishnancardio.com/coronary-angiogram',
                        'icon' => '<path d="M4 12h3l2-4 3 8 2-4h6"/><circle cx="18.5" cy="12" r="1.5"/>',
                    ],
                    [
                        'title' => 'Angioplasty',
                        'description' => 'Opens a narrowed or blocked coronary artery using a balloon and stent.',
                        'url' => 'https://drharikrishnancardio.com/coronary-angioplasty-stent-implantation',
                        'icon' => '<path d="M5 16c2-6 4-6 6 0s4 6 6 0"/><path d="M7 12h10"/><path d="M15 8l3 4-3 4"/>',
                    ],
                    [
                        'title' => 'Stent Implantation',
                        'description' => 'A small mesh tube placed during angioplasty to help keep the artery open.',
                        'url' => 'https://drharikrishnancardio.com/coronary-angioplasty-stent-implantation',
                        'icon' => '<path d="M8 5c-2 2.2-2 11.8 0 14"/><path d="M16 5c2 2.2 2 11.8 0 14"/><path d="M8 8h8M8 12h8M8 16h8"/>',
                    ],
                    [
                        'title' => 'TAVI / TAVR',
                        'description' => 'Catheter-based replacement of a narrowed aortic valve without open-heart surgery, for selected patients after heart-team evaluation.',
                        'url' => 'https://drharikrishnancardio.com/tavi-tavr-treatment-chennai',
                        'icon' => '<path d="M12 4v16"/><path d="M7 8c1.6 2 2.4 3.2 2.4 4S8.6 14 7 16"/><path d="M17 8c-1.6 2-2.4 3.2-2.4 4s.8 2 2.4 4"/><path d="M8 12h8"/>',
                    ],
                    [
                        'title' => 'Pacemaker Treatment',
                        'description' => 'An implanted device to regulate a slow or irregular heartbeat.',
                        'url' => 'https://drharikrishnancardio.com/permanent-pacemaker-implantation',
                        'icon' => '<rect x="8" y="4" width="8" height="7" rx="1.5"/><path d="M10 7h4"/><path d="M12 11v3"/><path d="M8 17c1.2-2 2.4-3 4-3s2.8 1 4 3"/><path d="M9 19h6"/>',
                    ],
                    [
                        'title' => 'Heart Failure Treatment',
                        'description' => 'Evaluation and treatment planning when the heart is not pumping as well as it should, with medicines and regular follow-up.',
                        'url' => 'https://drharikrishnancardio.com/crt-implantation',
                        'icon' => '<path d="M12 19s-6-3.6-6-8a3.4 3.4 0 0 1 6-1.6A3.4 3.4 0 0 1 18 11c0 4.4-6 8-6 8z"/><path d="M8 12h2l1-2 1.5 4 1-2H16"/>',
                    ],
                    [
                        'title' => 'ECG',
                        'description' => 'Records the heart\'s electrical activity and rhythm.',
                        'icon' => '<path d="M3 12h3l2-5 3 10 2-5h8"/>',
                    ],
                    [
                        'title' => 'Echocardiogram',
                        'description' => 'Ultrasound examination of heart structure and pumping function.',
                        'icon' => '<path d="M5 15c1.5-4 3-6 5-6 1.2 0 2 .8 2.5 2.2"/><path d="M12.5 11.2C13.2 8.8 14.4 7 16.2 7 18.4 7 20 9.2 20 12"/><path d="M4 18c2.2-1.4 4.4-2 8-2s5.8.6 8 2"/><circle cx="16" cy="12" r="1"/>',
                    ],
                    [
                        'title' => 'Holter Monitoring',
                        'description' => 'Continuous ECG monitoring for 24–48 hours to assess rhythm abnormalities.',
                        'icon' => '<rect x="6" y="4" width="12" height="16" rx="2"/><path d="M9 8h6"/><path d="M8 13h2l1.2-2 1.6 4 1.2-2H16"/>',
                    ],
                    [
                        'title' => 'Cardiac Health Checkup',
                        'description' => 'A basic heart evaluation with consultation and tests such as ECG and echocardiogram, as advised by the doctor.',
                        'icon' => '<path d="M8 4h6l2 2v14H8z"/><path d="M10 4.5V7h4"/><path d="M10.5 13.5c.4-1.2 1.1-1.8 1.5-1.8s1.1.6 1.5 1.8c.5-1 .9-1.5 1.5-1.5 1 0 1.5.8 1.5 1.8 0 2-2.2 3.4-4.5 4.7-2.3-1.3-4.5-2.7-4.5-4.7 0-1 .5-1.8 1.5-1.8.6 0 1 .5 1.5 1.5z"/>',
                    ],
                ];

                foreach ($services as $index => $service) :
                    $hasServicePage = !empty($service['url']);
                    $tag = $hasServicePage ? 'a' : 'article';
                ?>
                    <<?php echo $tag; ?>
                        class="treatment-card fade-in"
                        <?php if ($hasServicePage) : ?>
                            href="<?php echo htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8'); ?>"
                            aria-label="<?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?>"
                        <?php endif; ?>
                    >
                        <div class="treatment-card-overlay" aria-hidden="true"></div>
                        <div class="treatment-card-shape" aria-hidden="true"></div>
                        <div class="treatment-card-header">
                            <span class="treatment-card-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" focusable="false">
                                    <?php echo $service['icon']; ?>
                                </svg>
                            </span>
                            <span class="treatment-card-index"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <h3><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </<?php echo $tag; ?>>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Why Choose Us</span>
                <h2>Trusted Cardiology Expertise</h2>
            </div>
            <div class="choose-grid">
                <article class="accent-card fade-in">
                    <h3>Expert Cardiologist</h3>
                    <p>Experienced clinical judgment for simple and complex heart conditions.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Advanced Technology</h3>
                    <p>Modern diagnostic and treatment support for dependable care.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Accurate Diagnosis</h3>
                    <p>Detailed evaluation to understand symptoms and cardiac risk clearly.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Personalized Treatment</h3>
                    <p>Care plans tailored to patient needs, goals, and recovery journey.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-gradient">
        <div class="container">
            <div class="section-heading section-heading-light fade-in">
                <span class="eyebrow">How It Works</span>
                <h2>Your Heart Care Journey</h2>
            </div>
            <div class="timeline">
                <article class="timeline-step fade-in">
                    <span>01</span>
                    <h3>Consultation</h3>
                    <p>Discuss symptoms, medical history, and cardiac concerns.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>02</span>
                    <h3>Diagnosis</h3>
                    <p>Run appropriate cardiac tests for a clear clinical picture.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>03</span>
                    <h3>Treatment Planning</h3>
                    <p>Choose a treatment approach based on condition and risk.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>04</span>
                    <h3>Recovery Support</h3>
                    <p>Ongoing follow-up to support recovery and heart health.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="testimonials" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Testimonials</span>
                <h2>Patient Reviews</h2>
            </div>
            <div class="testimonial-grid">
                <article class="testimonial-card fade-in">
                    <div class="stars">Reassuring Consultation</div>
                    <p>"The doctor was very patient and explained the heart condition and treatment options in a simple way. We felt comfortable and confident throughout the consultation."</p>
                    <h3>Ramesh K.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">Professional Cardiac Care</div>
                    <p>"Very professional approach and excellent care. The doctor took time to understand the concerns, explain the diagnosis, and guide us through the next steps."</p>
                    <h3>Meena S.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">Compassionate Approach</div>
                    <p>"We appreciated the doctor's friendly nature and personal attention. Every question was answered patiently, making the entire consultation experience reassuring."</p>
                    <h3>Arun P.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">Trusted Heart Specialist</div>
                    <p>"An experienced and approachable cardiologist who gives clear guidance and takes patient concerns seriously. We are happy with the care and attention provided."</p>
                    <h3>Ravi K.</h3>
                </article>
            </div>
        </div>
    </section>

    <section id="appointment" class="section section-soft">
        <div class="container">
            <div class="appointment-layout">
                <div class="appointment-contact fade-in" id="contact">
                    <span class="eyebrow">Contact Us</span>
                    <h2>Plan Your Visit</h2>
                    <ul class="contact-list">
                        <li><strong>Address:</strong> 6, Rathinapuri, 3rd Street, Koyambedu, Chennai,Tamil Nadu 600107</li>
                        <li><strong>TAVI enquiries:</strong> <a href="tel:+919840169159">098401 69159</a></li>
                        <li><strong>Monday - Saturday:</strong> 5:30 PM - 8:30 PM</li>
                        <li><strong>Sunday:</strong> Closed</li>
                    </ul>
                    <div class="appointment-map">
                        <iframe title="Clinic map" src="https://www.google.com/maps?q=6%2C%20Rathnapuri%2C%20Koyambedu%2C%20Chennai%2C%20Tamil%20Nadu%20600107&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>

                <div class="appointment-card fade-in">
                    <span class="eyebrow">Book Appointment</span>
                    <h2>Book Your Cardiology Visit</h2>
                    <form class="appointment-form" id="appointmentForm" novalidate data-thank-you-url="<?php echo htmlspecialchars($thankYouUrl, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="form-row">
                            <label for="name">Name <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="text" id="name" name="name" minlength="2" maxlength="60" pattern="[A-Za-z .]{2,60}" title="Enter letters and spaces only" autocomplete="name" required>
                        </div>
                        <div class="form-row">
                            <label for="mobile">Phone Number <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="tel" id="mobile" name="mobile" inputmode="numeric" minlength="10" maxlength="10" pattern="[6-9][0-9]{9}" title="Enter a valid 10-digit phone number" autocomplete="tel" required>
                        </div>
                        <div class="form-row">
                            <label for="email">Email <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="email" id="email" name="email" maxlength="120" autocomplete="email" required>
                        </div>
                        <div class="form-row">
                            <label for="specialty">Specialty <span class="required-star" aria-hidden="true">*</span></label>
                            <select id="specialty" name="specialty" required>
                                <option value="">Choose a specialty</option>
                                <?php foreach ($services as $service) : ?>
                                    <option value="<?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <label for="appointment_time">Date &amp; Time <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="datetime-local" id="appointment_time" name="appointment_time" required>
                        </div>
                        <button class="btn btn-primary btn-full" type="submit" id="appointmentSubmitBtn">Submit</button>
                        <p class="form-note">Your information is used only for appointment coordination.</p>
                    </form>
                    <!-- form-build: emailjs-v5 -->
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
