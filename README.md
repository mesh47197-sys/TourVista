# TOURVISTA website

## Included
- Six main pages: Home, Destinations, Packages, Booking, About Us and Contact.
- Shared responsive CSS and JavaScript.
- Destination filtering and pre-filled booking fields.
- Booking/contact enquiry handler (`submit-enquiry.php`) that saves submissions to `data/enquiries.csv`. It uses no database.

## Run with XAMPP
1. Extract the `TOURVISTA` folder into your XAMPP `htdocs` folder.
   Example on Windows: `C:\\xampp\\htdocs\\TOURVISTA`
2. Start **Apache** in the XAMPP Control Panel.
3. Open `http://localhost/TOURVISTA/` in your browser.
4. Test the booking form. After submission, look for `data/enquiries.csv`.

Do not open the site by double-clicking `index.html` if you want the PHP form to work. It must run through `http://localhost/`.

## Images
The sample travel photos are loaded from Unsplash image URLs, so an internet connection is needed for them to appear. They are not AI-generated images. For offline use, download properly licensed photographs and place them in `images/`, then update the image URLs in the HTML/CSS.

## Before publishing
- Replace the placeholder email and phone details on `contact.html` with real TOURVISTA contact details.
- Package prices are sample/indicative only. Confirm all prices, inclusions and availability before advertising them.
- This is an enquiry form, not a payment system or instant booking confirmation.
- For a public production website, add HTTPS, spam protection, privacy information and secure server-side handling. Protect the `data` folder from direct web access before deployment.

## Main file
`index.html` is the homepage and remains the main entry point.


