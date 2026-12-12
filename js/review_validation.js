/*
 * review_validation.js  (share_your_experience.html)
 * Validation function 2 of Part 4: validateReviewForm checks the "Tell Us About Your Purchase" form
 * before it is sent to process_review.php.
 *
 * Types of validation used:
 *   (a) Required fields   -> name, item name, comment, agreement
 *   (b) Regular expressions -> name (letters only) and email
 *   (c) Length / range    -> name 3-40, item 3-60, comment 10-300 characters
 *   (d) Logical rule      -> a low rating (1 or 2 stars) needs a longer comment (30+ characters)
 * Error messages are written in the red .invalid-feedback box under each field.
 */

// Show (or clear) the error of one field. Returns true when the field is valid.
function setFieldResult(input, message) {
  var box = input.parentElement.querySelector('.invalid-feedback');
  if (message === '') {
    input.classList.remove('is-invalid');
    input.classList.add('is-valid');
  } else {
    input.classList.remove('is-valid');
    input.classList.add('is-invalid');
    if (box) { box.textContent = message; }
  }
  return message === '';
}

function validateReviewForm(event) {
  var allValid = true;
  var name = document.getElementById('name');
  var email = document.getElementById('email');
  var item = document.getElementById('item');
  var comment = document.getElementById('comment');
  var agree = document.getElementById('agree');

  // Name: required + letters/spaces only + 3 to 40 characters
  var nameText = name.value.trim();
  var nameMsg = '';
  if (nameText === '') { nameMsg = 'Please enter your name.'; }
  else if (!/^[A-Za-z؀-ۿ][A-Za-z؀-ۿ '\-]{2,39}$/.test(nameText)) {
    nameMsg = 'Name must be 3 to 40 letters (no numbers or symbols).';
  }
  allValid = setFieldResult(name, nameMsg) && allValid;

  // Email: required + pattern name@domain.ext
  var emailText = email.value.trim();
  var emailMsg = '';
  if (emailText === '') { emailMsg = 'Please enter your email.'; }
  else if (!/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9\-]+(?:\.[A-Za-z0-9\-]+)*\.[A-Za-z]{2,}$/.test(emailText)) {
    emailMsg = 'Enter a valid email such as name@example.com.';
  }
  allValid = setFieldResult(email, emailMsg) && allValid;

  // Product or seller name: required + 3 to 60 characters
  var itemLength = item.value.trim().length;
  var itemMsg = '';
  if (itemLength === 0) { itemMsg = 'Please enter the product or seller name.'; }
  else if (itemLength < 3 || itemLength > 60) { itemMsg = 'The name must be between 3 and 60 characters.'; }
  allValid = setFieldResult(item, itemMsg) && allValid;

  // Comment: 10 to 300 characters, and the logical rule about low ratings
  var rating = Number(document.querySelector('input[name="rating"]:checked').value);
  var commentLength = comment.value.trim().length;
  var commentMsg = '';
  if (commentLength < 10 || commentLength > 300) {
    commentMsg = 'The comment must be between 10 and 300 characters (now ' + commentLength + ').';
  } else if (rating <= 2 && commentLength < 30) {
    commentMsg = 'For a rating of ' + rating + ' star(s), please explain the problem in at least 30 characters.';
  }
  allValid = setFieldResult(comment, commentMsg) && allValid;

  // Agreement checkbox is required
  agree.classList.toggle('is-invalid', !agree.checked);
  if (!agree.checked) { allValid = false; }

  // Stop the submit when something is wrong; otherwise the form goes to process_review.php
  if (!allValid) { event.preventDefault(); }
}

document.getElementById('reviewForm').addEventListener('submit', validateReviewForm);
document.getElementById('reviewForm').addEventListener('reset', function () {
  document.querySelectorAll('#reviewForm .is-valid, #reviewForm .is-invalid').forEach(function (el) {
    el.classList.remove('is-valid', 'is-invalid');
  });
});
