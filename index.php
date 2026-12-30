<html>
	<head>
		<title>CheatDevice Remastered</title>
		
		<meta charset="utf-8"/>
		<meta property="og:title" content="CheatDevice Remastered"/>
		<meta property="og:type" content="website"/>
		<meta property="og:description" content="for Liberty City & Vice City Stories"/>
		<meta property="og:url" content="https://cheatdeviceremastered.com/"/>
		<meta property="og:site_name" content="CheatDevice Remastered"/>
		
		<meta name="viewport" content="width=device-width, initial-scale=0.8"> 
		
		<link rel="shortcut icon" href="res/favicon.ico">
		<link rel="icon" href="res/favicon.ico">
		
		<link rel="stylesheet" type="text/css" href="style.css">
		
		<script src="lightbox2/js/lightbox-plus-jquery.min.js"></script>
		<link rel="stylesheet" href="lightbox2/css/lightbox.min.css">
	</head>

	<body>

		<!--<div>					
			<img src="res/psp1000black.png"  width="50%" style="position:absolute; z-index:-1; max-width: 818px; opacity:0.1; top:-60px; right:-300px; transform: rotate(10deg);" >
			<img src="res/vita1000white.png" width="50%" style="position:absolute; z-index:-1; max-width:1225px; opacity:0.1; top:1000px; left:-350px;  transform: rotate(-10deg);">
			<img src="res/vcs.png"           width="20%" style="position:absolute; z-index:-1; max-width: 800px; opacity:0.05; top:200px; left:100px;   transform: rotate(5deg);">
			<img src="res/lcs.png"           width="22%" style="position:absolute; z-index:-1; max-width: 602px; opacity:0.05; top:650px; right:50px;   transform: rotate(-5deg);">
		</div>-->
			
			
		<div id="mainbox">
			
			<?php include 'header.php' ?>
					
				<div id="contentbox">
					
					<p>The original <a href="https://gtamods.com/wiki/CheatDevice_(LCS)" target="_blank">CheatDevice by <i>Edison Carter</i></a> was one of the first homebrews ever to run on firmwares 2.01, 2.5 and 2.6! It had a big fan base and lots of functionality added over time. Sadly the Liberty City version wasn't updated and thus missing out on fixes after <a href="https://gtaforums.com/topic/260039-cheatdevice/" target="_blank">Vice City Stories' release</a> etc.</p>
					<p>After over 15 years later, with this remastered version (remake actually) I re-created the whole project from ground up whenever I had some freetime. It is one plugin for both Stories Games now and compatible with all versions!! <i>(excluding the Japanese releases)</i></p>
				
					<table align="center">
						<tr>
							<td>
								<center><p><b>Original</b></p><img src="res/Cheat_Device_1.0g.jpg" style="width:100%;"></center>
							</td>
							<td width="10px"></td>
							<td>
								<center><p><b>Remastered</b></p><img src="res/remastered.gif" style="width:100%; max-width:480px;" ></center>
							</td>	
						</tr>	
					</table><br>
					
					
					<p>When booting the game it will take a little longer to start as thats where all the magic happens. Once in-game, just like with the original, the menu can be opened and closed by pressing <b>L + UP</b>. And when saving your cheat preferences from the menu a config file will be created which automatically re-loads everything the next time you start the game. But there really is so much more so why don't you go take a look yourself..</p>
					<p>Happy Cheating! :)</p><br><br>

					

					<h3>Changes & new features</h3>
					<p>Aside from my own discoveries re-creating everything, lots of functions that were previously only available via UserCheats were added as default ones. Due to all these new options, <b>categories were added</b> as well as the <b>menu adjusted to scroll</b> instead of using pages. These are the major and most noteworthy new functions:</p><br>
					<table align="center">
						<tr>
							<td>
								<b>Improvements to the original:</b>
								<li>now works with all game versions (except JP)
								<li>now works with High Memory Layout & other plugins
								<li>navigating the menu will not affect game controls
								<li>now utilizing the games fonts & blocking UI elements
								<li>getting names & texts directly from memory
								<li>expanded & enhanced HexEditor
								<li>no more menu flickering!!
								<li>lots of fixes & improvements
								<li>...
							</td>
							<td width="10%"></td>
							<td>
								<b>New Features:</b>
								<li>skipable Intro Movies
								<li>Character Model swapping
								<li>completely disable traffic and pedestrians
								<li>FreeCamera
								<li>Map & MiniMap options
								<li>Speed'O'meter
								<li>makes German version uncut again
								<li>Pickup & Vehicle spawner
								<li>real random loadscreens!
								<li>advanced Editors for stats, settings etc
								<li>UserScripts
								<li>...
							</td>
						</tr>
					</table>						
					<br><br>
					
					
					<h3>But.. Why?!</h3>
					<p>As a child I loved playing with the CheatDevice and seeing this menu loaded via a simple savefile was like dark magic to me.. So I swore myself to understand and learn how to achieve this myself someday. Over the last years I worked on this little project whenever I had some freetime on & off. I am surely no expert in C or reverse engineering but this project helped and I learned a lot. I never intended to release this initially but why keep it for myself. I bet one or two nostalgic oldtimers might have some fun with this just like me.</p>
					<br><br>	
					
					
					<h3>Gallery</h3>
					<div>
						  <?php
							$path = 'gallery/';
							if(is_dir($path)){ //check if dir exists
								$result = array();
								$directory = new DirectoryIterator($path);
								$extensions = array("png","jpg","jpeg","gif","JPG","PNG","JPEG","GIF"); //whitelist
								foreach($directory as $fileinfo) { //works with PHP >= 5.2
									if($fileinfo->isFile()) { // must be a file
										$extension = strtolower(pathinfo($fileinfo->getFilename(), PATHINFO_EXTENSION)); // file extension
										if(in_array($extension, $extensions)) { // check if extension match
											$result[] = $fileinfo->getFilename(); // add to result
										}
									}
								}
								sort($result); 
								echo "<br>";
								foreach($result as $filename) { //add images
									$image_path = $path.$filename;
									echo '<a href="'.$image_path.'" data-lightbox="gallery" style="padding:2px;">';
										echo '<img src="'.$image_path.'" alt="'.$filename.'" title="" width="146px" height="75px" style="border:solid #FFFFFF 1px; padding:1px;"/>';
									echo '</a>';
								}
							
							} else { //"screenshots"-folder doesn't exist
								echo "<p>No gallery found</p>";
							}			

						   ?>
						</div><br><br>
					
					<h3>To-Do / Priorities:</h3>
					<p></p><br>
					<table id="kanban" align="center">	
						<tr>
							<th style="color:green; width:50%;">Done (will be in next release)</th>
							<th style="color:lightgreen;">In progress</th>
						</tr>
						<tr>							
							<td>
								<!--<li>-->
								
							</td>
							<td>
								<!--<li>-->
								
							</ul></td>
						</tr>
					</table><br>	
					<table id="kanban" align="center">	
						<tr>	
							<th style="color:yellow;">Next up</th>
							<th style="color:orange;">Low prio</th>
							<th style="color:red;">Maybe</th>
						</tr>
						<tr>
							<td>
								<li>User Cheats txts
								<li>further fill Editor(s)
							</td>
							<td>
								<li>Multiplayer Cheats
								<li>Search Memory function
								<li>disable Vehicle Side mission
								<li>initiate screen with progressbar
								<li>bring back "Snow-Mod"
								<li>remove LC's ocean pipes visually
								<li>Freecam for cutscenes
								<li>multiplayer patches for xlink
								<li>First Person Camera
							</td>
							<td>
								<!--<ul>-->
								<li>Savegame load control
								<li>real custom music support
								<li>texture replacement system
								<li>file redirect system
								<!--</ul>-->
							</td>
						</tr>
					</table><br>	
					
					
					<h3>Known Bugs</h3><p>
					<li>resetting water level in VCS keeps lower areas flooded. (backup / reload needed)
					<li>health- / damage-bar overflow in missions with Health / indestructable cheats
					<li>heavy player cheat breaks boat physics
					<li>starting LCS multiplayer on PSP/Vita might fail if host starts match on same island
					<li>soundbugs with 60FPS cheat on PPSSPP
					</p><br><br>
					
					
					<h3>Best Experience</h3>
					<p>Although this plugin is designed to work with all game versions, models and settings the following setup will grant you the best experience possible.</p>
					<center><img src="res/vita1000white.png" style="width:80%; max-width:1225px;" >
					<p>Vita OLED model + <a href="https://github.com/TheOfficialFloW/Adrenaline" target="_blank">Adrenaline eCFW</a> +  <a href="https://github.com/TheOfficialFloW/RemasteredControls/releases/tag/GTARemastered" target="_blank">GTA Remastered prx</a> + <a href="https://github.com/TheOfficialFloW/GTANativeRes" target="_blank">GTANativeRes prx</a> + High Memory Layout + 333mhz Game clock + 60 FPS Cheat</p>
					<p>For PPSSPP it is highly recommended to install the <a href="https://github.com/Freakler/ppsspp-GTARemastered/releases" target="_blank">right analog stick camera control</a> plugin as well! <i>(alternatively use: <a href="https://gtaforums.com/topic/905739-psp-right-analog-stick-control-cwcheat/" target="_blank">LCS</a> & <a href="https://gtaforums.com/topic/911196-right-analog-stick-patchppsspp/" target="_blank">VCS</a>)</i></p>
					</center><br><br>
					
					<h3>Thanks & Greetings to</h3>
					<p style="font-family:courier;">Edison Carter, vettefan88, Waterbottle, Jeremie Blanc, ADePSP, Joek2100, Sousanator, Rasal, joek2100, PSPHacker108, Mister Enchilada, Durka Durka Mahn, Skiller, theY4Kman, Noru, KING_REY-S, thehambone, the NSA, gtaforums.com, gtamods.com, gtamodding.ru, aap, firehead, TheFlow, Silent, neur0n, Samilop "Cimmerian" Iter, darkdraggy, hrydgard, unknownbrackets, Micsuit / danssmnt, NielsB, metehan989, DenielX, Acid_Snake ..many more and everyone else from back then contributing and supporting!</p>
					<br><br>
					
					
					<!--<h3>Discord</h3>
					<p>If you want to chat, help or simply got a question feel free to join the discord <a href="https://discord.gg/bfUgscGnz9" target="_blank">right here</a>!</p>
					<br><br>-->
					
					
					<!--<h3>Changelog</h3>
					<p>v1.0b</p>
					<li>added support for use with PPSSPP
					<li>added color-box for ped/vehicle-colors editor
					<li>adjusted World-Gravity value bounds and config
					<li>added N.O.S. boost cheat for vehicles
					<li>changed fast scrolling in Editors (now hold R-Trigger + LEFT / RIGHT)
					<li>increased height limit for helicopters in LCS (thanks to darkdraggy)
					<br><br>-->

					<!--<center><div id="infobox" style="width:65%;">
						<span style="font-family:Verdana; color:#000000; font-size:18px;"><b>- Information -</b><br>Several users have reported problems with the latest PPSSPP release in combination with this plugin, so please use 1.13.1 or older for now!</span><br><br>
						<span style="font-family:Verdana; color:#000000; font-size:18px;">If you get a black screen change PPSSPP's CPU clock to 1000 to fix this!</span>
						<br>
					</div></center><br>-->
				
					<center><table border="0" style="width:90%">
						<tr>
							<td <!-- style="vertical-align: top;" -->
								<center>
								<h3>Contact / Support:</h3>				
								<a href="https://discord.gg/7DERFmkgYq" target="_blank">
									<div id="discord-button">
									<img src="res/discord.png" style="width:30px; padding-right:8px;">
									<span>Join the Discord</span>
									</div>
								</a>
								</center>
							</td>
							<td>	
								<center>
								<h3>Download:</h3>
								<a href="https://github.com/Freakler/CheatDeviceRemastered/" target="_blank">
									<div id="download-button">
									<img src="res/download.png" style="width:30px; padding-right:5px;">
									<span>cheatdevice_remastered.zip<br><i style="font-size:12px;">v1.0h3 (27th Mar. 2026) - via GitHub</i></span>
									</div>
								</a>
								</center>
							</td>
							<td>	
								<center>
								<h3>UserScripts:</h3>
								<a href="https://github.com/Freakler/CheatDeviceRemastered-UserScripts" target="_blank">
									<div id="script-button">
									<img src="res/github.png" style="width:30px; padding-right:5px;">
									<span>via GitHub</span>
									</div>
								</a>
								</center>
							</td>
						</tr>
					</table></center><br>


					<center><p><a href="https://github.com/Freakler/CheatDeviceRemastered#changelog" target="_blank">View Changelog history..</a></p></center>
					<br>
				
				</div>		
		
		</div>
		
		<?php include 'footer.php' ?>
		
		
			
		
	</body>
</html>

