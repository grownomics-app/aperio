<?php
/**
 * Template Name: Careers
 *
 * Aperio Theme — template-careers.php
 *
 * Careers page template. Mirrors careers.html.
 *
 * Source: careers.html (JS bundle: 094313ac)
 */

get_header();
?>

<main class="page-wrapper"><div class="global-styles w-embed"><style>

/* Get rid of top margin on first element in any rich text element */
.w-richtext > :not(div):first-child, .w-richtext > div:first-child > :first-child {
  margin-top: 0 !important;
}

/* Get rid of bottom margin on last element in any rich text element */
.w-richtext>:last-child, .w-richtext ol li:last-child, .w-richtext ul li:last-child {
	margin-bottom: 0 !important;
}

/* 
Make the following elements inherit typography styles from the parent and not have hardcoded values. 
Important: You will not be able to style for example "All Links" in Designer with this CSS applied.
Uncomment this CSS to use it in the project. Leave this message for future hand-off.
*/
/*
a,
.w-input,
.w-select,
.w-tab-link,
.w-nav-link,
.w-dropdown-btn,
.w-dropdown-toggle,
.w-dropdown-link {
  color: inherit;
  text-decoration: inherit;
  font-size: inherit;
}
*/

/* Prevent all click and hover interaction with an element */
.pointer-events-off {
	pointer-events: none;
}

/* Enables all click and hover interaction with an element */
.pointer-events-on {
  pointer-events: auto;
}

/* Snippet enables you to add class of div-square which creates and maintains a 1:1 dimension of a div.*/
.div-square::after {
  content: "";
  display: block;
  padding-bottom: 100%;
}

/*Hide focus outline for main content element*/
    main:focus-visible {
    outline: -webkit-focus-ring-color auto 0px;
}

/* Make sure containers never lose their center alignment*/
.container-medium, .container-small, .container-large {
  margin-right: auto !important;
  margin-left: auto !important;
}

/*Reset selects, buttons, and links styles*/
.w-input, .w-select, a {
color: inherit;
text-decoration: inherit;
font-size: inherit;
}

/*Apply "..." after 3 lines of text */
.text-style-3lines {
    display: -webkit-box;
    overflow: hidden;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

/* Apply "..." after 2 lines of text */
.text-style-2lines {
    display: -webkit-box;
    overflow: hidden;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
/* Apply "..." at 100% width */
.truncate-width { 
		width: 100%; 
    white-space: nowrap; 
    overflow: hidden; 
    text-overflow: ellipsis; 
}
/* Removes native scrollbar */
.no-scrollbar {
    -ms-overflow-style: none;  // IE 10+
    overflow: -moz-scrollbars-none;  // Firefox
}

.no-scrollbar::-webkit-scrollbar {
    display: none; // Safari and Chrome
}

/* Adds inline flex display */
.display-inlineflex {
  display: inline-flex;
}

/* These classes are never overwritten */
.hide {
  display: none !important;
}

@media screen and (max-width: 991px) {
    .hide, .hide-tablet {
        display: none !important;
    }
}
  @media screen and (max-width: 767px) {
    .hide-mobile-landscape{
      display: none !important;
    }
}
  @media screen and (max-width: 479px) {
    .hide-mobile{
      display: none !important;
    }
}
 
.margin-0 {
  margin: 0rem !important;
}
  
.padding-0 {
  padding: 0rem !important;
}

.spacing-clean {
padding: 0rem !important;
margin: 0rem !important;
}

.margin-top {
  margin-right: 0rem !important;
  margin-bottom: 0rem !important;
  margin-left: 0rem !important;
}

.padding-top {
  padding-right: 0rem !important;
  padding-bottom: 0rem !important;
  padding-left: 0rem !important;
}
  
.margin-right {
  margin-top: 0rem !important;
  margin-bottom: 0rem !important;
  margin-left: 0rem !important;
}

.padding-right {
  padding-top: 0rem !important;
  padding-bottom: 0rem !important;
  padding-left: 0rem !important;
}

.margin-bottom {
  margin-top: 0rem !important;
  margin-right: 0rem !important;
  margin-left: 0rem !important;
}

.padding-bottom {
  padding-top: 0rem !important;
  padding-right: 0rem !important;
  padding-left: 0rem !important;
}

.margin-left {
  margin-top: 0rem !important;
  margin-right: 0rem !important;
  margin-bottom: 0rem !important;
}
  
.padding-left {
  padding-top: 0rem !important;
  padding-right: 0rem !important;
  padding-bottom: 0rem !important;
}
  
.margin-horizontal {
  margin-top: 0rem !important;
  margin-bottom: 0rem !important;
}

.padding-horizontal {
  padding-top: 0rem !important;
  padding-bottom: 0rem !important;
}

.margin-vertical {
  margin-right: 0rem !important;
  margin-left: 0rem !important;
}
  
.padding-vertical {
  padding-right: 0rem !important;
  padding-left: 0rem !important;
}

select {
  /* Reset. */
  border: unset;

  /* Style */

  /* Arrow */
  appearance: none;
  background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23131313%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
  background-repeat: no-repeat;
  background-position: right 0.8rem top 50%;
  background-size: 0.65rem auto;
}

select.is-dark, select.translation-selector_selector {
  background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23333333%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
}

select.translation-selector_selector {
  background-position: right 1rem top 50%;
}

.button.is-icon-arrow {
	background-position: right 32px top 50%;
}

.button.is-icon-arrow:hover {
	background-position: right 28px top 50%;
}

.button.is-icon-arrow.is-medium {
	background-position: right 26px top 50%;
}

.button.is-icon-arrow.is-medium:hover {
	background-position: right 22px top 50%;
}

.button.is-icon-arrow.is-compact {
	background-position: right 21px top 50%;
}

.button.is-icon-arrow.is-compact:hover {
	background-position: right 17px top 50%;
}

.button-arrow-blog {
	background-position: right 21px top 50%;
}

.button-arrow-blog:hover {
	background-position: right 17px top 50%;
}

.button.is-small.is-icon-arrow {
	background-position: right 15px top 50% !important;
}

.button.is-small.is-icon-arrow:hover {
	background-position: right 10px top 50% !important;
}

.button.is-icon-arrow.is-download {
	background-position: right 32px top 50%;
}

.button.is-icon-arrow.is-download:hover {
	background-position: right 32px top 55%;
}

.button.is-link {
	background-position: right 5px top 50% !important;
}

.button.is-link:hover {
	background-position: right 0px top 50% !important;
}

.button.is-link-small {
	background-position: right 5px top 50% !important;
}

.button.is-link-small:hover {
	background-position: right 0px top 50% !important;
}

.tool-popover_component {
	backdrop-filter: blur(3px);
}

/* Blog */

.blog-header_big-feature .blog-header_image-featured, .blog-header_big-feature h2 {
    transition: all .2s;
}

.blog-header_big-feature:hover .blog-header_image-featured {
	filter: brightness(80%);
}

.blog-header_big-feature:hover h2 {
	color: var(--blue);
}

.blog-header_article .blog-header_image-article, .blog-header_article .blog-header_article-title {
	transition: all .2s;
}

.blog-header_article:hover .blog-header_image-article {
	filter: brightness(80%);
}

.blog-header_article:hover .blog-header_article-title {
	color: var(--blue);
}

</style></div><header class="section_header-1-photo-bg"><div class="padding-global"><div class="container-large"><div class="padding-section-header-short"><div class="header-1-black_component"><div class="margin-bottom margin-xlarge"><div class="text-align-center"><div class="max-width-large"><h1 class="heading-style-h1"><span class="g--text-color-white">Ready for a new challenge?</span></h1></div></div></div><div class="header-1-black_image-wrapper"><a id="product-demo-video-button" href="/archive/demo-old" class="play-button-red_component w-inline-block"><div class="play-button-blue_bg"></div><div id="product-video-cta" class="play-button-red_play-image-wrapper"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61773e075641c25864fa6691_play%204.svg" loading="eager" alt="white play button icon" class="play-button-blue_play-image"></div></a></div></div></div></div></div></header><section class="jobs2"><div class="jobs-container"><div class="jobs-section-heading-container"><h3 class="h2-64px-split-left"><span class="_40-opacity">Join the team</span> at Close</h3></div><div class="job-department-container"><div class="w-embed w-script"><div id="ashby_embed"></div>
  <script>
    window.__ashbyBaseJobBoardUrl = "https://jobs.ashbyhq.com/Close"
  </script>
  <script id="ashby-script" src="https://jobs.ashbyhq.com/Close/embed"></script></div></div></div></section><section class="section_right-bullets background-color-light-gradient"><div class="padding-global"><div class="container-large"><div class="padding-section-medium"><div class="right-bullets_component"><div class="right-bullets_header"><h2 class="heading-style-h3">People-first benefits.</h2><p class="text-size-large text-color-black-60">Close is proud to offer benefits that empower healthy life-work balance and exemplify our core values. These may vary depending on the country you work from.</p></div><div class="w-layout-grid right-bullets_grid"><div class="right-bullets_image-wrapper"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/659d777a866a348123993678_built-in-logo.webp" loading="lazy" width="576" sizes="(max-width: 767px) 100vw, 576px" alt="" srcset="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/659d777a866a348123993678_built-in-logo-p-500.webp 500w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/659d777a866a348123993678_built-in-logo-p-800.webp 800w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/659d777a866a348123993678_built-in-logo.webp 1072w" class="right-bullets_image"></div><div class="right-bullets_content"><div class="benefits-accordion-wrapper"><div id="about-benefits-dropdown" data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940b80" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c7310ae30fbcd8bb4b90e2_calendar-48-blue.svg" loading="lazy" alt="Paid time off and family leave" class="benefits-accordion-icon"><div class="benefits-accordion-heading">Paid time off and family leave</div><img alt="" src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">Your health and wellbeing are important. Close provides 5 weeks of PTO that increases with longevity, plus a 1-week all-company winter holiday break. We also offer paid caregiver leave.</p></div><div data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940b88" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c7310a3858491c2882f97d_heart-pulse-48-blue.svg" loading="lazy" alt="Medical, dental, and vision coverage" class="benefits-accordion-icon"><div class="benefits-accordion-heading">Medical, dental, and vision coverage</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" loading="lazy" alt="" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">Close pays 99% of all monthly premiums for employees, plus significant dependent stipends and multiple plan options.</p></div><div data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940b90" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c7310a1c74317009c454bc_receipt-48-blue.svg" loading="lazy" alt="401k with 6% match" class="benefits-accordion-icon"><div class="benefits-accordion-heading">401k with 6% match</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" loading="lazy" alt="" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">To help you plan for your financial future, Close offers a 6% salary match on your 401k contributions.</p></div><div data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940b98" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c7310ade36032843323cee_data-pie-48-blue.svg" loading="lazy" alt="Company goal-based bonus" class="benefits-accordion-icon"><div class="benefits-accordion-heading">Company goal-based bonus</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" loading="lazy" alt="" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">After your first year of employment at Close, you are eligible for our bonus program. Our team members benefit from set bonus pools contingent on meeting company goals.</p></div><div data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940ba0" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c7310a6169a13d9c6adffb_trophy-48-blue.svg" loading="lazy" alt="Paid 4-week sabbatical" class="benefits-accordion-icon"><div class="benefits-accordion-heading">Paid 4-week sabbatical</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" loading="lazy" alt="" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">We appreciate and reward our team members&#x27; longevity with a fully disconnected, paid sabbatical every 5 years.</p></div><div data-w-id="9c7a9bee-b65c-0149-dcf5-04517c940ba8" style="opacity:0" class="benefits-accordion-dropdown"><div class="benefits-accordion-question"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c731093e43b101e169535a_timer-48-blue.svg" loading="lazy" alt="Flexible working hours" class="benefits-accordion-icon"><div class="benefits-accordion-heading">Flexible working hours</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/61f1a969f39352748b2ff7f5_chevron-right-hompage.svg" loading="lazy" alt="" class="benefits-accordion-arrow"></div><p style="opacity:0" class="benefits-accordion-paragraph">Our team is autonomous and empowered. We encourage and prioritize asynchronous work. This means flexible working hours without micromanagement and possible 4-day workweeks.</p></div></div></div></div></div></div></div></div></section><section class="section_l-txt-r-txt-feature"><div class="padding-global"><div class="container-large"><div class="padding-section-medium"><div class="l-txt-r-txt-feature_component"><div class="w-layout-grid left-right_grid"><div class="right-bullets_content"><h2 class="heading-style-h4">What&#x27;s it like to work at Close?</h2><p class="text-color-black-60">Meet our Leadership Team, hear employee testimonials, and learn what to expect in our interview process––even before you decide to apply.</p><div><a href="/about" class="button is-icon-arrow is-medium is-red w-button">Learn about the Close team</a></div></div><div id="w-node-a9aa746e-45ff-ba1d-3e66-50d32b3e0d82-ac3e32e8" class="l-txt-r-txt-feature_image-wrapper"><a href="#" class="heading-video-video-wrapper w-inline-block w-lightbox"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/6658c5b907d49d46acaa431e_about-video-player.webp" loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/6658c5b907d49d46acaa431e_about-video-player-p-500.webp 500w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/6658c5b907d49d46acaa431e_about-video-player.webp 800w" alt=""><div id="careers-culture-video-cta" class="video-button-no-blur full-width about"></div><script type="application/json" class="w-json">{
  "items": [
    {
      "url": "https://close.wistia.com/medias/jzi0boont1",
      "originalUrl": "https://close.wistia.com/medias/jzi0boont1",
      "width": 940,
      "height": 529,
      "thumbnailUrl": "https://embed-ssl.wistia.com/deliveries/ba6bb593f7c56ed88ba71efccd347f29.jpg?image_crop_resized=960x540",
      "html": "<iframe class=\"embedly-embed\" src=\"//cdn.embedly.com/widgets/media.html?src=https%3A%2F%2Ffast.wistia.net%2Fembed%2Fiframe%2Fjzi0boont1&display_name=Wistia%2C+Inc.&url=https%3A%2F%2Fclose.wistia.com%2Fmedias%2Fjzi0boont1&image=https%3A%2F%2Fembed-ssl.wistia.com%2Fdeliveries%2Fba6bb593f7c56ed88ba71efccd347f29.jpg%3Fimage_crop_resized%3D960x540&key=c4e54deccf4d4ec997a64902e9a30300&type=text%2Fhtml&schema=wistia\" width=\"940\" height=\"529\" scrolling=\"no\" title=\"Wistia, Inc. embed\" frameborder=\"0\" allow=\"autoplay; fullscreen\" allowfullscreen=\"true\"></iframe>",
      "type": "video"
    }
  ],
  "group": ""
}</script></a></div></div></div></div></div></div></section><section class="section_right-bullets background-color-gray"><div class="padding-global"><div class="container-large"><div class="padding-section-medium"><div class="right-bullets_component"><div class="right-bullets_header"><h2 class="heading-style-h3"><span class="text-color-black-40">What to expect in the</span> Close hiring process</h2><p class="text-size-large text-color-black-60">We care deeply about the candidate experience, so each interview flow may vary depending on the role. We strive to provide an environment that respects the time and energy of both our candidates and internal team.</p></div><div class="center-text_image-wrapper max-width-full"><div class="faq-dropdown-wrapper"><div id="about-hiring-dropdown" data-w-id="a5de931a-057c-aa5f-30f4-855d64503561" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c4abfaf9ff02616a04d247_no1-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Application Review</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">Our application process promotes equitable and unbiased hiring practices. We ask a short series of questions, similar to what you would be asked in the first interview. This helps us learn more about you right from the start, so please be sure to answer each question thoughtfully. All applications are reviewed by a team member; qualified applications undergo secondary review. Regardless of fit, we will let you know if you&#x27;re moving forward.</p></div><div data-w-id="a5de931a-057c-aa5f-30f4-855d64503569" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c4abfafbfe8256122fb2fb_no2-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Video Intro Call</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">You&#x27;ll first meet with the hiring manager or People Operations team. We seek to understand you, your background, professional goals, and what’s important to you when choosing your next position and company. This call is an opportunity for you to ask questions about the role, company, culture, values, or product.</p></div><div data-w-id="a5de931a-057c-aa5f-30f4-855d64503571" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c4abfac89ee3a836a6fe7e_no3-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Skills Assessment</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">This is a hypothetical prompt designed to resemble key aspects of this role&#x27;s responsibilities. Each take-home project is thoughtfully designed by the hiring manager to include a grading system, concise directions, and clear goals. These projects may take between 3-6 hours to complete depending on the role. However, we never use your work product.</p></div><div data-w-id="a5de931a-057c-aa5f-30f4-855d64503579" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c4abfa9b33be5d22006335_no4-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Video Interviews</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">After the skills assessment, we&#x27;ll dive into your technical skills during 1 to 2 interviews hosted by your potential colleagues. This step focuses on the specifics of the role and provides you an opportunity to ask the team about their experiences at Close.</p></div><div data-w-id="a5de931a-057c-aa5f-30f4-855d64503581" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62c4abfaf08e103eff1edbae_no5-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Video Interview with Founder</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">Interviews conclude with a 1:1, 30-minute call with one of our Co-Founders or VP of Engineering. These are typically honest conversations that allow you the opportunity to discuss any outstanding questions. Our founders are active leaders at Close and genuinely interested in every person who joins the team.</p></div><div data-w-id="a5de931a-057c-aa5f-30f4-855d64503589" class="faq-dropdown white"><div class="faq-question-wrapper white"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/62fe58b107128fa0aea57c1c_step-6-icon-48-blue.svg" loading="lazy" alt="" class="hiring-no-icon"><div class="faq-heading white">Reference Checks</div><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/619e0078088979ec04440c8d_chevron-right%204.svg" loading="lazy" alt="" class="faq-arrow"></div><p class="faq-paragraph white">We’ll ask you to provide three references who can speak to your professional experience––ideally at least one of whom you&#x27;ve reported to. These calls help us validate what we already believe to be true based on our interviews with you.</p></div></div></div></div></div></div></div></section><div class="section_cta-1 background-color-blue-gradient-full"><div class="padding-global"><div class="container-large"><div class="padding-section-medium"><div class="cta-1_component"><div class="cta-1_content"><h2 class="heading-style-h3">Got a referral?</h2><p class="text-size-large text-color-white-60"><a href="mailto:talent@close.com" class="g--text-color-white">Introduce us</a> to someone in your network who would be a great fit for one of our open roles. We’ll send you a $1,000 referral bonus for successful hires.</p><div class="cta-1_button-wrapper"><a href="mailto:talent@close.com" class="button is-icon-arrow is-transparent w-button">Contact us</a></div></div><div class="cta-1_image-wrapper"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/665a16f636dacc9e655606d3_close-team-members-waypoints.webp" loading="lazy" sizes="(max-width: 767px) 100vw, 562px" width="562" alt="" srcset="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/665a16f636dacc9e655606d3_close-team-members-waypoints-p-500.webp 500w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/665a16f636dacc9e655606d3_close-team-members-waypoints-p-800.webp 800w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/665a16f636dacc9e655606d3_close-team-members-waypoints-p-1080.webp 1080w, https://cdn.prod.website-files.com/61717799a852418a278cfa9b/665a16f636dacc9e655606d3_close-team-members-waypoints.webp 1613w" class="cta-1_image"></div></div></div></div></div></div>

<?php get_footer(); ?>
