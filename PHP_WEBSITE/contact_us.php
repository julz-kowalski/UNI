<?php
    $title = "Contact Us";
    include ('include/header.inc');
    include('include/nav.inc');
?>

<div class = "form">
    <h1>Contact Us:</h1>
	<form method="POST" action="contactqry.php" enctype="multipart/form-data" id="contact">

		<label>Name:</label>
		<input id="name" type="text" name="name">
		<span id="name_error" style=" display: none; color: red;">Name is invalid</span>
		<br><br>
		<label>Subject:</label>
		<input id="subject" type = "text" name="subject">
		<span id = "subject_error" style = "display: none; color: red;">subject is invalid</span>
		<br><br>
		<label>Details:</label>
		<br>
		<textarea cols="50" rows="5" id="details" name="description"></textarea>
		<span id="detail_error" style="display: none; color: red;">details is invalid</span>
		<br><br>
		<button type="submit">Submit</button>

	</form>

</div>
<script>
    document.getElementById('contact').addEventListener('submit', function(event) {
        event.preventDefault();

        let isValid = true;
        document.querySelectorAll('.error').forEach(el => el.style.display = 'none');


        const name = document.getElementById('name').value.trim();
        if (name === '') {
            document.getElementById('name_error').style.display = 'block';
            isValid = false;
        }


        const subject = document.getElementById('subject').value.trim();
        if (subject == '') {
            document.getElementById('subject_error').style.display = 'block';
            isValid = false;
        }

        const message = document.getElementById('details').value.trim();
        if (message == '') {
            document.getElementById('detail_error').style.display = 'block';
            isValid = false;
        }

        if (isValid) {
            this.submit();
        }
    });
</script>


<?php
echo

include 'include/footer.inc';
?>
