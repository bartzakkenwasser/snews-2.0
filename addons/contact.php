<?php

// CONTACT FORM
function public_contact() {
	if (!isset($_POST['contactform'])) {
		$_SESSION[_SITE.'time'] = time();
		echo '
			<div class="contactbox">
				<h2>'.l('contact').'</h2>
				<p>'.l('required').'</p>
				<form method="post" action="'._SITE.'" id="post" accept-charset="UTF-8">
					<p>
						<label for="name">* ',l('name'),'</label>:<br />
						<input type="text" name="name" id="name" maxlength="100" class="text" value="" />
					</p>
					<p>
						<label for="email">* ',l('email'),'</label>:<br />
						<input type="text" name="email" id="email" maxlength="320" class="text" value="" />
					</p>
					<p>
						<label for="weblink">',l('url'),'</label>:<br />
						<input type="text" name="weblink" id="weblink"  maxlength="160" class="text" value="" />
					</p>
					<p>
						<label for="message">* ',l('message'),'</label>:<br />
						<textarea name="message" rows="5" cols="5" id="message"></textarea>
					</p>
					',mathCaptcha(),'
					<p>
						<input type="hidden" name="ip" id="ip" value="',$_SERVER['REMOTE_ADDR'],'" />
						<input type="hidden" name="time" id="time" value="',time(),'" />
						<input type="submit" name="contactform" id="contactform" class="button" value="',l('submit'),'" />
					</p>
				</form>
			</div>';
	} else if (isset($_SESSION[_SITE.'time'])) {
		$to = s('website_email');
		$subject = s('contact_subject');

		$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
		$mail = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
		$url = isset($_POST['weblink']) && is_string($_POST['weblink']) ? trim($_POST['weblink']) : '';
		$message = isset($_POST['message']) && is_string($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';
		$ip = isset($_POST['ip']) && is_string($_POST['ip']) ? $_POST['ip'] : '';
		$time = isset($_POST['time']) && is_numeric($_POST['time']) ? (int)$_POST['time'] : 0;

		if ($name === '' || mb_strlen($name) > 300 || preg_match('/[\n\r]/', $name)) {
			$name = null;
		}
		if ($mail === '' || mb_strlen($mail) < 7 || mb_strlen($mail) > 320 || preg_match('/[\n\r]/', $mail)) {
			$mail = null;
		}
		if ($url === '') {
			$url = null;
		} else if (mb_strlen($url) < 5 || mb_strlen($url) > 160 || strpos($url, '?') !== false || preg_match('/[\n\r]/', $url)) {
			$url = null;
		}
		if ($message === '' || mb_strlen($message) < 11 || mb_strlen($message) > 6000) {
			$message = null;
		}
		$time = ($_SESSION[_SITE.'time'] === $time && (time() - $time) > 10) ? $time : null;

		if ($ip !== '' && $ip === ($_SERVER['REMOTE_ADDR'] ?? '') && $time
			&& $name && $mail && $message && checkMathCaptcha())
		{
			unset($_SESSION[_SITE.'time']);
			$send_array = array(
				'to' => $to,
				'name' => $name,
				'email' => $mail,
				'message' => $message,
				'ip' => $ip,
				'url' => $url,
				'subject' => $subject);
			send_email($send_array);
		}
		else {
			echo notification(1, l('contact_not_sent'), 'contact');
		}
	}
}
?>