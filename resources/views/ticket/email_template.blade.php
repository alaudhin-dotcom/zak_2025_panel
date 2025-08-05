<?php
$apple_wallet_img = 'https://reg.zak.glass/images/a_p_wallet.png';
$common_apple_wallet_img = 'https://zak.glass/2024/images/a_p_wallet.png';
if (@$country_id == 191 || @$country_id == 64) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 191 . '.png';   //Saudi Arabia
} else if (@$country_id == 148) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 148 . '.png';   //Morocco and Montreal
} else if (@$country_id == 181 || @$country_id == 234) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 181 . '.png';   //Russia and Tashkent
} else if (@$country_id == 217) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 217 . '.png';    //Thailand
} else if (@$country_id == 223) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 223 . '.png';    //Turkey
} else if (@$country_id == 211) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 211 . '.png';    //Stockholm
} else if (@$country_id == 142) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 142 . '.png';    //Madrid and Mexico
} else if (@$country_id == 205) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 205 . '.png';    //Madrid and Mexico
} else if (@$country_id == 30) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 30 . '.png';    //Sao Paulo
} else if (@$country_id == 85) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 85 . '.png';    //Greece
} else if (@$country_id == 107) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 107 . '.png';    //Italy
} else if (@$country_id == 81) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 81 . '.png';    //Georgia
} else if (@$country_id == 75) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 75 . '.png';    //Paris
} else if (@$country_id == 44) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 44 . '.png';    //Shanghai
} else if (@$country_id == 116) {
	$apple_wallet_img = 'https://reg.zak.glass/images/2025/ap_' . 116 . '.png';    //south korea
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<style type="text/css">
		@media only screen and (max-width: 550px),
		screen and (max-device-width: 550px) {
			body[yahoo] .buttonwrapper {
				background-color: transparent !important;
			}

			body[yahoo] .button {
				padding: 0 !important;
			}

			body[yahoo] .button a {
				background-color: #9b59b6;
				padding: 15px 25px !important;
			}
		}

		@media only screen and (min-device-width: 601px) {
			.content {
				width: 600px !important;
			}

			.col387 {
				width: 387px !important;
			}
		}

		html * {
			font-family: helvetica !important;
		}
	</style>
</head>

<body bgcolor="#fff" style="margin: 0; padding: 0;" yahoo="fix">
	<table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="600" style="width: 450pt; background: rgb(237, 237, 237); border-collapse: collapse; margin: auto !important;">
		<tbody>
			<tr>
				<td style="padding: 7.5pt 22.5pt;" id="m_-958183502244202477main_skeleton_table">
					<table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="580" style="width: 435pt; background: white; border-collapse: collapse;" id="m_-9581835022442024774633_14">
						<tbody>
							<tr>
								<td valign="top" style="padding: 0cm; margin: auto !important; width: 580px !important; line-height: 1.42857 !important;">
									<div align="center">
										<table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="580" style="width: 435pt;">
											<tbody>
												<tr>
													<td valign="top" style="padding: 0cm;">
														<div style="position: relative;">
															@if($headerImage != '' )
															<img border="0" width="580" style="width: 6.0416in;" id="_x0000_i1027" src="{{ url($headerImageS) }}" />
															@else
															<img border="0" width="580" style="width: 6.0416in;" id="_x0000_i1027" src="{{ url('/public/images/banner.jpg') }}">
															@endif
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
					<table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="580" style="background: white; border-collapse: collapse; margin: auto !important; width: 580px !important; line-height: 1.42857 !important;" id="m_-9581835022442024774596_13">
						<tbody>
							<tr>
								<td style="padding: 7.5pt 22.5pt;font-size: 14px;">
									<p>
										<span style="color: black;">
											<?php
											if (!empty($emailText)) {
												// echo $emailText;
												$event_calendar_code = '<a href="https://www.addevent.com/event/' . @$calendar_code . '+apple" rel="noopener noreferrer" target="_blank" style="background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);"><img src="https://ci6.googleusercontent.com/proxy/9qWN4WO84Ze7LbyKWh0ES0qWmdIKQ0LT3pUyHlBx-GnovijEkVcUPtG4Wwu3e2vSIj1jOQdqz674N_6sG8hjIlCxNvkN7tQGnjWqkGQuMrpg=s0-d-e1-ft#https://cdn.addevent.com/libs/imgs/icon-emd-share-apple-t1.png" alt="Apple" width="45"></a><a href="https://www.addevent.com/event/' . @$calendar_code . '+google" rel="noopener noreferrer" target="_blank" style="background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);"><img src="https://ci5.googleusercontent.com/proxy/qb3xt3CFETihOgF55_vA-As0j7zFl2Igcv-sLShS90RR7sHDta5IjDHRVgHe8vwxjkw4lqXoe1t9Mn1Pamvo5c2K5xvPEmI76beVOI_lzAtRHw=s0-d-e1-ft#https://cdn.addevent.com/libs/imgs/icon-emd-share-google-t1.png" alt="Google" width="45"></a><a href="https://www.addevent.com/event/' . @$calendar_code . '+office365" rel="noopener noreferrer" target="_blank" style="background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);"><img src="https://ci6.googleusercontent.com/proxy/fb9UH4hgh9bHaYFvItDHbUyGFG95IcwRH9QxiMRKwq9hm1QJxLotEi-ovTC-vkCTM5geHUOfXSDFwCDxjDBb256BJJATP1VBaifPd43o6tyukWGbjg=s0-d-e1-ft#https://cdn.addevent.com/libs/imgs/icon-emd-share-office365-t1.png" alt="Office 365" width="45"></a><a href="https://www.addevent.com/event/' . @$calendar_code . '+outlook" rel="noopener noreferrer" target="_blank" style="background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);"><img src="https://ci5.googleusercontent.com/proxy/YFwJExqo_T3wzCxPqQ4q7yufCVPCt2CFHpI0ZOybNWQvuiXOHoVvaiXRlbcFPRathBTdiJ-Pkxsvdgo-MPtk9wu4nKo-bu8aJpUkDHA15fj7Rew=s0-d-e1-ft#https://cdn.addevent.com/libs/imgs/icon-emd-share-outlook-t1.png" alt="Outlook" width="45"></a><a href="https://www.addevent.com/event/' . @$calendar_code . '+outlookcom" rel="noopener noreferrer" target="_blank" style="background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);"><img src="https://ci3.googleusercontent.com/proxy/9LI3RKjBhD89sz4F8QFyG41lXQSmZa-jIInFzmWZAh4f4FCx616TuJopbsQKgCkqhnXxdzW24tkux6_Z3BW5HP_NXs3vH7M5Pax3kDMF453F3MbCyeM=s0-d-e1-ft#https://cdn.addevent.com/libs/imgs/icon-emd-share-outlookcom-t1.png" alt="Outlook.com" width="45"></a>';
												$event_share_code = '&nbsp;&nbsp;&nbsp;&nbsp;<a href="https://www.facebook.com/sharer/sharer.php?u=https://' . @$share_url . '/share" title="Facebook" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://www.facebook.com/sharer/sharer.php?u=https://' . @$share_url . '/share" style="color: rgb(51, 51, 51); font-family: Circular-AddEvent, Arial, "><img src="https://' . @$share_url . '/images/facebook.png" alt="facebook" class="CToWUd" data-bit="iit" style="border: none; width: 25px; display: inline;" width="45" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="https://twitter.com/intent/tweet?url=https://' . @$share_url . '/share" title="Twitter" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://twitter.com/intent/tweet?url=https://' . @$share_url . '/share" style="color: rgb(51, 51, 51); font-family: Circular-AddEvent, Arial, "><img src="https://' . @$share_url . '/images/twitter.png" alt="twitter" class="CToWUd" data-bit="iit" style="border: none; width: 25px; display: inline;" width="45" border="0"></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=https://' . @$share_url . '/share" title="LinkedIn" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://www.linkedin.com/shareArticle?mini=true&amp;url=http://' . @$share_url . '/share" style="color: rgb(51, 51, 51); font-family: Circular-AddEvent, Arial, "><img src="https://' . @$share_url . '/images/linkedin.png" alt="linkedin" class="CToWUd" data-bit="iit" style="border: none; width: 25px; display: inline;" width="45" border="0"></a>';
												$emailText1 = str_replace('{add_event_code}', $event_calendar_code, $emailText);
												$emailText_1 = str_replace('{add_share_code}', $event_share_code, $emailText1);
												// if (@$apple_pass_link != '') {
												$common_replace = $emailText_1;
												$add_google_apple_wallet = '<a href="' . @$apple_pass_link . '"><img src="' . @$common_apple_wallet_img . '" alt="Apple-eng" width="200"></a>';
												$add_google_apple_wallet_local = '<a href="' . @$apple_pass_link . '"><img src="' . @$apple_wallet_img . '" alt="Apple-local" width="200"></a>';
												$common_replace_1 = str_replace('{add_google_apple_wallet}', $add_google_apple_wallet, $common_replace);
												$common_replace_2 = str_replace('{add_google_apple_wallet_local}', $add_google_apple_wallet_local, $common_replace_1);
												echo $common_replace_2;
												// } else {
												// 	echo str_replace(array('{add_google_apple_wallet_local}','{add_google_apple_wallet}'), ' ',$emailText_1);
												// }
											}
											?>
										</span>
									</p>
								</td>
							</tr>
							<tr>
								<td style="padding: 0cm;"></td>
							</tr>
						</tbody>
					</table>
					<table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="580" style="background: white; border-collapse: collapse; margin: auto !important; width: 580px !important; line-height: 1.42857 !important;" id="m_-9581835022442024774599_16">
						<tbody>
							<tr>
								<td width="450" style="width: 337.5pt; padding: 7.5pt 22.5pt;font-size: 12px ! important;">
									<?php echo $footerText; ?>
								</td>
								<td width="130" style="width: 97.5pt; padding: 7.5pt 22.5pt;">
									<p class="MsoNormal" style="text-align: right;"><span style="color: black;"><img border="0" id="_x0000_i1026" dfsrc="{{ url($footerImageS) }}" src="{{ url($footerImageS) }}" saveddisplaymode=""></span>
									</p>
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
	</table>
</body>

</html>