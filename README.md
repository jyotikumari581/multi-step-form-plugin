# MS Multi Step Popup Form

A lightweight WordPress plugin that creates a multi-step popup form triggered by a custom class.

---

##  Features

* Multi-step form (Email → Name → Phone → Success)
* Popup trigger using `.ms-form` class
* AJAX form submission
* Sends email to WordPress admin
* Input validation (email, name, phone)
* Phone number auto-formatting
* Responsive design 

---

## Installation

1. Download or clone this plugin folder

2. Upload it to:

   `/wp-content/plugins/`

3. Go to **WordPress Admin → Plugins**

4. Activate **MS Multi Step Popup Form**

---

## Usage

Add the class `ms-form` to any button or link:
 
<a href="#" class="ms-form">Open Form</a> 
---

## Email Handling

* Form submissions are sent to:

  → WordPress Admin Email
  (Settings → General → Admin Email)

* Uses "wp_mail()" function

 If emails are not received, install an SMTP plugin like:

* WP Mail SMTP

 