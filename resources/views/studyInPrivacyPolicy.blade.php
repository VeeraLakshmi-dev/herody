<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Privacy Policy | Study International UK Limited</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="icon" type="image/svg+xml" href="https://gostudyin.com/wp-content/uploads/2025/12/si-icon.svg">
  <style>
    :root {
      --primary-color: #1a2b4a;
      --secondary-color: #e63946;
      --light-bg: #f8f9fa;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.7;
      color: #333;
    }
    
    .hero-section {
      background: linear-gradient(135deg, rgba(26, 75, 140, 0.85), rgba(42, 107, 197, 0.85)),
                  url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center;
      background-size: cover;
      color: white;
      padding: 80px 0;
      text-align: center;
    }
    
    .hero-section h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    
    .intro-text {
      background: var(--light-bg);
      padding: 40px;
      border-left: 4px solid var(--secondary-color);
      margin: 40px 0;
    }
    
    .table-of-contents {
      background: white;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 30px;
      margin-bottom: 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .table-of-contents h5 {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 20px;
    }
    
    .table-of-contents a {
      color: #495057;
      text-decoration: none;
      display: block;
      padding: 8px 0;
      transition: all 0.3s;
    }
    
    .table-of-contents a:hover {
      color: var(--secondary-color);
      padding-left: 10px;
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 700;
      margin-top: 50px;
      margin-bottom: 25px;
      padding-bottom: 10px;
      border-bottom: 3px solid var(--secondary-color);
    }
    
    .subsection-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-top: 30px;
      margin-bottom: 15px;
    }
    
    .highlight-box {
      background: #fff3cd;
      border-left: 4px solid #ffc107;
      padding: 20px;
      margin: 20px 0;
      border-radius: 4px;
    }
    
    .data-table {
      margin: 30px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .data-table th {
      background: var(--primary-color);
      color: white;
      font-weight: 600;
      padding: 15px;
    }
    
    .data-table td {
      padding: 15px;
      vertical-align: top;
    }
    
    .contact-card {
      background: var(--light-bg);
      border-radius: 8px;
      padding: 30px;
      margin: 30px 0;
    }
    
    .contact-card i {
      color: var(--secondary-color);
      margin-right: 10px;
    }
    
    .link-highlight {
      color: var(--secondary-color);
      font-weight: 600;
      text-decoration: none;
    }
    
    .link-highlight:hover {
      text-decoration: underline;
    }
    
    ul.custom-list {
      list-style: none;
      padding-left: 0;
    }
    
    ul.custom-list li {
      padding-left: 25px;
      position: relative;
      margin-bottom: 10px;
    }
    
    ul.custom-list li:before {
      content: "▸";
      color: var(--secondary-color);
      position: absolute;
      left: 0;
      font-weight: bold;
    }
    
    .sticky-sidebar {
      position: sticky;
      top: 20px;
    }
    
    @media (max-width: 768px) {
      .hero-section h1 {
        font-size: 2rem;
      }
      
      .sticky-sidebar {
        position: relative;
      }
    }
    .hero-logo {
        height: 70px;   /* desktop default */
        width: auto;
    }
    
    /* Mobile view */
    @media (max-width: 576px) {
        .hero-logo {
            height: 45px;
        }
    }

  </style>
</head>
<body>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container">
      <a href="{{ url('/studyIn') }}" class="mb-3" style="position: absolute; top: 20px; left: 20px;">
        <img src="{{asset('images/studyIn_logo.png')}}" alt="GoStudyIn Logo" class="mb-4 hero-logo">
      </a>
      <h1>Privacy Policy</h1>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container my-5">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-4 mb-4">
        <div class="sticky-sidebar">
          <div class="table-of-contents">
            <h5><i class="fas fa-list"></i> Table of Contents</h5>
            <a href="#section1">1. Important Information and Who We Are</a>
            <a href="#section2">2. Types of Personal Data We Collect About You</a>
            <a href="#section3">3. How Is Your Personal Data Collected?</a>
            <a href="#section4">4. How We Use Your Personal Data</a>
            <a href="#section5">5. Disclosures of Your Personal Data</a>
            <a href="#section6">6. International Transfers</a>
            <a href="#section7">7. Data Security</a>
            <a href="#section8">8. Data Retention</a>
            <a href="#section9">9. Your Legal Rights</a>
            <a href="#section10">10. Contact Details</a>
            <a href="#section11">11. Complaints</a>
            <a href="#section12">12. Changes to the Privacy Policy</a>
            <a href="#section13">13. Third Party Links</a>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="col-lg-8">
        <!-- Introduction -->
        <div class="intro-text">
          <p>This privacy policy sets out how <span class="link-highlight">Study International UK Limited</span> uses and protects your personal data. This privacy policy is provided in a layered format so you can click through to the specific areas set out below.</p>
        </div>

        <!-- Section 1 -->
        <h2 class="section-title" id="section1">1. Important Information and Who We Are</h2>
        
        <h4 class="subsection-title">Privacy Policy</h4>
        <p>This privacy policy gives you information about how <span class="link-highlight">S.I. UK (LONDON) LTD</span> collects and uses your personal data through your use of this website, including any data you may provide when you register with us.</p>

        <h4 class="subsection-title">Controller</h4>
        <p><span class="link-highlight">S.I. UK (LONDON) LTD</span> is the controller and responsible for your personal data (collectively referred to as "COMPANY", "we", "us" or "our" in this privacy policy).</p>
        
        <p>We have appointed a data protection officer (DPO) who is responsible for overseeing questions in relation to this privacy policy. If you have any questions about this privacy policy, including any requests to exercise your legal rights (paragraph 9), please contact the DPO using the information set out in the contact details section (paragraph 10).</p>

        <!-- Section 2 -->
        <h2 class="section-title" id="section2">2. The Types of Personal Data We Collect About You</h2>
        
        <p>Personal data means any information about an individual from which that person can be identified.</p>
        
        <p>We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>

        <div class="highlight-box">
          <p><strong>Important:</strong> This website is not intended for children (those under the age of 13), and we do not knowingly collect data relating to children.</p>
        </div>

        <p>We collect personal information, such as names, addresses, email addresses, telephone numbers, when submitted by you during the registration process.</p>

        <p>We will share your details with registered and contracted university partners and other educational institutions (Partner Universities) in regards of your interest in studying there.</p>

        <p>Registering with us mean you understand that we will collect information about you and share it with educational institutions.</p>

        <ul class="custom-list">
          <li><strong>Identity Data</strong> includes first name, last name, username or similar identifier, marital status, title, date of birth and sex.</li>
          <li><strong>Contact Data</strong> includes email address and telephone numbers.</li>
          <li><strong>Technical Data</strong> includes internet protocol (IP) address, your login data, browser type and version, time zone setting and location, browser plug-in types and versions, operating system and platform, device ID and other technology on the devices you use to access this website.</li>
          <li><strong>Interests and Profile Data</strong> includes, your interests, your university preferences, your course preferences, and other information about you that may be relevant to an application to a Partner University.</li>
        </ul>

        <!-- Section 3 -->
        <h2 class="section-title" id="section3">3. How Is Your Personal Data Collected?</h2>
        
        <p>We use different methods to collect data from and about you including through:</p>

        <div class="highlight-box">
          <p><strong>Note:</strong> This website is not intended for children (those under the age of 13), and we do not knowingly collect data relating to children.</p>
        </div>

        <p>We collect personal information, such as names, addresses, email addresses, telephone numbers, when submitted by you during the registration process. We will share your details with registered and contracted university partners and other educational institutions (Partner Universities) in regards of your interest in studying there.</p>

        <p>Registering with us mean you understand that we will collect information about you and share it with educational institutions.</p>

        <h4 class="subsection-title">Your interactions with us.</h4>
        <p>You may give us your personal data by filling in online forms or by corresponding with us by phone, email or otherwise. This includes personal data you provide when you:</p>

        <ul class="custom-list">
          <li>register with us;</li>
          <li>create an account on our website;</li>
          <li>subscribe to publications;</li>
          <li>request marketing to be sent to you;</li>
          <li>enter a competition, promotion or survey; or</li>
          <li>give us feedback or contact us.</li>
        </ul>

        <h4 class="subsection-title">Automated technologies or interactions.</h4>
        <p>As you interact with our website, we will automatically collect Technical Data about your equipment, browsing actions and patterns. We collect this personal data by using cookies, server logs and other similar technologies. Please see our cookie policy for further details.</p>

        <h4 class="subsection-title">Third parties or publicly available sources.</h4>
        <p>We may receive personal data about you from various third parties as set out below:</p>

        <ul class="custom-list">
          <li>Technical Data is collected from the following parties:
            <ul class="custom-list">
              <li>analytics providers;</li>
              <li>advertising networks; and</li>
              <li>search information providers.</li>
            </ul>
          </li>
          <li>Identity and Contact Data is collected from publicly available sources.</li>
        </ul>

        <!-- Section 4 -->
        <h2 class="section-title" id="section4">4. How We Use Your Personal Data</h2>
        
        <p>We have set out below, in a table format, a description of all the ways we plan to use the various categories of your personal data, and which of the legal bases we rely on to do so. We have also identified what our legitimate interests are where appropriate.</p>

        <table class="table table-bordered data-table">
          <thead>
            <tr>
              <th>Purpose/Use</th>
              <th>Type of Data</th>
              <th>Legal Basis and Retention Period</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>To register you</td>
              <td>
                <strong>Identity:</strong> name, nationality<br>
                <strong>Contact:</strong> email, phone number, address<br>
                <strong>Profile:</strong> university of interest, courses of interest
              </td>
              <td>
                This data is necessary for our legitimate interests.<br><br>
                We obtain this data to support your expression of interest in our partner universities, keep our records updated and manage our relationship with you.<br><br>
                We will retain this data for 2 years from our last interaction with you.
              </td>
            </tr>
            <tr>
              <td>To market our services and educational institutions to you</td>
              <td>
                <strong>Identity:</strong> name, nationality<br>
                <strong>Contact:</strong> email, phone number, address<br>
                <strong>Profile:</strong> university of interest, courses of interest
              </td>
              <td>
                This data is necessary for our legitimate interests.<br><br>
                We obtain this data to support your expression of interest in our partner universities, keep our records updated and manage our relationship with you.<br><br>
                We will retain this data for 2 years from our last interaction with you.
              </td>
            </tr>
            <tr>
              <td>To manage our relationship with you</td>
              <td>
                <strong>Identity:</strong> name, nationality<br>
                <strong>Contact:</strong> email, phone number, address<br>
                <strong>Profile:</strong> university of interest, courses of interest<br>
                <strong>Communications:</strong> Any correspondence we have with you
              </td>
              <td>
                This data is necessary for our legitimate interests.<br><br>
                We obtain this data to support your expression of interest in our partner universities, keep our records updated and manage our relationship with you.<br><br>
                We will retain this data for 2 years from our last interaction with you.
              </td>
            </tr>
            <tr>
              <td>To administer and protect our business and website</td>
              <td>Usage and Technical</td>
              <td>
                This data is necessary for our legitimate interests.<br><br>
                We obtain this data to ensure we can provide a functioning and secure website.<br><br>
                We may also obtain this data to assess user experience.
              </td>
            </tr>
          </tbody>
        </table>

        <h4 class="subsection-title">Opting out of marketing</h4>
        <p>You can also choose to "Reject All" cookies in the cookie banner.</p>

        <p>However, if you use your browser settings to block all cookies (including essential cookies) you may not be able to access all or parts of our website.</p>

        <p>Further, you can disable the "Marketing" category in our cookie consent settings if you would like to opt out of marketing-related activities, including advertisements on social media platforms, remarketing content, and tracking.</p>

        <p>Additionally, if you would like to stop receiving marketing emails, you can opt out anytime via the unsubscribe link at the bottom of our emails.</p>

        <p>You have additional rights including rights to request your data is deleted in certain circumstances and these are set out in section 9.</p>

        <h4 class="subsection-title">Cookies</h4>
        <p>For more information about the cookies we use and how to change your cookie preferences, please see <a href="#" class="link-highlight">Cookie policy</a>.</p>

        <!-- Section 5 -->
        <h2 class="section-title" id="section5">5. Disclosures of Your Personal Data</h2>
        
        <p>We may share your personal data where necessary for the purposes described in section 4 as follows.</p>

        <ul class="custom-list">
          <li>Partner Universities based in the UK.</li>
          <li>Third parties to whom we may choose to sell, transfer or merge parts of our business or our assets. Alternatively, we may seek to acquire other businesses or merge with them. If a change happens to our business, then the new owners may use your personal data in the same way as set out in this privacy policy.</li>
        </ul>

        <p>We require all third parties to respect the security of your personal data and to treat it in accordance with the law. We do not allow our third-party service providers to use your personal data for their own purposes and only permit them to process your personal data for specified purposes and in accordance with our instructions.</p>

        <!-- Section 6 -->
        <h2 class="section-title" id="section6">6. International Transfers</h2>
        
        <p>We may transfer your personal data to service providers that carry out certain functions on our behalf. This may involve transferring personal data internationally to countries which have laws that do not provide the same level of data protection as the UK law.</p>

        <p>Whenever we transfer your personal data out of the UK to service providers, we ensure a similar degree of protection is afforded to it by ensuring appropriate safeguards are in place.</p>

        <p>We may use specific standard contractual terms approved for use in the UK which give the transferred personal data the same protection as it has in the UK, namely the International Data Transfer Agreement or The International Data Transfer Addendum to the European Commission's standard contractual clauses for international data transfers. To obtain a copy of these contractual safeguards, please contact us.</p>

        <!-- Section 7 -->
        <h2 class="section-title" id="section7">7. Data Security</h2>
        
        <p>We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used or accessed in an unauthorised way, altered or disclosed. In addition, we limit access to your personal data to those employees, agents, contractors and other third parties who have a business need to know. They will only process your personal data on our instructions and they are subject to a duty of confidentiality.</p>

        <ul class="custom-list">
          <li>We have put in place procedures to deal with any suspected personal data breach and will notify you and any applicable regulator of a breach where we are legally required to do so.</li>
        </ul>

        <!-- Section 8 -->
        <h2 class="section-title" id="section8">8. Data Retention</h2>
        
        <h4 class="subsection-title">How long will you use my personal data for?</h4>
        <p>We will only retain your personal data for as long as reasonably necessary to fulfil the purposes we collected it for, including for the purposes of satisfying any legal, regulatory, tax, accounting or reporting requirements. We may retain your personal data for a longer period in the event of a complaint or if we reasonably believe there is a prospect of litigation in respect to our relationship with you.</p>

        <p>To determine the appropriate retention period for personal data, we consider the amount, nature and sensitivity of the personal data, the potential risk of harm from unauthorised use or disclosure of your personal data, the purposes for which we process your personal data and whether we can achieve those purposes through other means, and the applicable legal, regulatory, tax, accounting or other requirements.</p>

        <p>In some circumstances you can ask us to delete your data: see paragraph 9 below for further information.</p>

        <p>In some circumstances we will anonymise your personal data (so that it can no longer be associated with you) for research or statistical purposes, in which case we may use this information indefinitely without further notice to you.</p>

        <!-- Section 9 -->
        <h2 class="section-title" id="section9">9. Your Legal Rights</h2>
        
        <p>You have a number of rights under data protection laws in relation to your personal data.</p>

        <p>You have the right to:</p>

        <ul class="custom-list">
          <li><strong>Request access to your personal data</strong> (commonly known as a "subject access request"). This enables you to receive a copy of the personal data we hold about you and to check that we are lawfully processing it.</li>
          
          <li><strong>Request correction of the personal data</strong> that we hold about you. This enables you to have any incomplete or inaccurate data we hold about you corrected, though we may need to verify the accuracy of the new data you provide to us.</li>
          
          <li><strong>Request erasure of your personal data</strong> in certain circumstances. This enables you to ask us to delete or remove personal data where there is no good reason for us continuing to process it. You also have the right to ask us to delete or remove your personal data where you have successfully exercised your right to object to processing (see below), where we may have processed your information unlawfully or where we are required to erase your personal data to comply with local law. Note, however, that we may not always be able to comply with your request of erasure for specific legal reasons which will be notified to you, if applicable, at the time of your request.</li>
          
          <li><strong>Object to processing</strong> of your personal data where we are relying on a legitimate interest (or those of a third party) as the legal basis for that particular use of your data (including carrying out profiling based on our legitimate interests). In some cases, we may demonstrate that we have compelling legitimate grounds to process your information which override your right to object.</li>
          
          <li>You also have the absolute right to object any time to the processing of your personal data for <strong>direct marketing</strong> purposes (see <em>OPTING OUT OF MARKETING</em> in paragraph 4).</li>
        </ul>

        <p>If you wish to exercise any of the rights set out above, please send an email to <a href="mailto:privacy@studyin-uk.com" class="link-highlight">privacy@studyin-uk.com</a>.</p>

        <h4 class="subsection-title">No fee usually required</h4>
        <p>You will not have to pay a fee to access your personal data (or to exercise any of the other rights). However, we may charge a reasonable fee if your request is clearly unfounded, repetitive or excessive. Alternatively, we could refuse to comply with your request in these circumstances.</p>

        <h4 class="subsection-title">What we may need from you</h4>
        <p>We may need to request specific information from you to help us confirm your identity and ensure your right to access your personal data (or to exercise any of your other rights). This is a security measure to ensure that personal data is not disclosed to any person who has no right to receive it. We may also contact you to ask you for further information in relation to your request to speed up our response.</p>

        <h4 class="subsection-title">Time limit to respond</h4>
        <p>We try to respond to all legitimate requests within one month. Occasionally it could take us longer than a month if your request is particularly complex or you have made a number of requests. In this case, we will notify you and keep you updated.</p>

        <!-- Section 10 -->
        <h2 class="section-title" id="section10">10. Contact Details</h2>
        
        <div class="contact-card">
          <p>If you have any questions about this privacy policy or about the use of your personal data or you want to exercise your privacy rights, please contact our DPO:</p>
          
          <p><i class="fas fa-envelope"></i> Email address: <a href="mailto:privacy@studyin-uk.com" class="link-highlight">privacy@studyin-uk.com</a></p>
          
          <p><i class="fas fa-map-marker-alt"></i> Postal address: <span class="link-highlight">Office 147, Floor One, Liberation Station, Esplanade, St. Helier, JE2 3AS, Jersey</span></p>
        </div>

        <!-- Section 11 -->
        <h2 class="section-title" id="section11">11. Complaints</h2>
        
        <p>You have the right to make a complaint at any time to the Jersey Office of the Information Commissioner (ICO), the Jersey regulator for data protection issues (www.jerseyoic.org). We would, however, appreciate the chance to deal with your concerns before you approach the ICO so please contact us in the first instance.</p>

        <!-- Section 12 -->
        <h2 class="section-title" id="section12">12. Changes to the Privacy Policy and Your Duty to Inform Us of Changes</h2>
        
        <p>We keep our privacy policy under regular review.</p>

        <p>It is important that the personal data we hold about you is accurate and current. Please keep us informed if your personal data changes during your relationship with us, for example a new address or email address.</p>

        <!-- Section 13 -->
        <h2 class="section-title" id="section13">13. Third-Party Links</h2>
        
        <p>This website may include links to third-party websites, plug-ins and applications. Clicking on those links or enabling those connections may allow third parties to collect or share data about you. We do not control these third-party websites and are not responsible for their privacy statements. When you leave our website, we encourage you to read the privacy policy of every website you visit.</p>

      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
      <p class="mb-0">&copy; 2026 Study International UK Limited. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>