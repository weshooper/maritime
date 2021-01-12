<?php
$pages = array(
	'/a_different_lowestoft.html' => array(
		'title'	=> 'Some Missing Features of a Grand Old Town',
		'link'	=> 'A Different Lowestoft'
	),
	'/smile_from_lowestoft.html' => array(
		'title'	=> 'A celebration of bygone scenes, achievements and features',
		'link'	=> 'A Smile From Old Lowestoft'
	),
    '/brooke_of_lowestoft.html' => array(
        'title'	=> 'The First Eighty Years',
        'link'	=> 'Brooke of Lowestoft'
    ),
    '/eastern_coach_works.html' => array(
		'title'	=> 'The East Anglian bus and coach builder',
		'link'	=> 'Coachwork by Eastern Coachworks'
	),
    '/coastal_contrasts_lowestoft.html' => array(
		'title'	=> 'Bygone Scenes along the Coast: Corton – Lowestoft – Pakefield – Kessingland',
		'link'	=> 'Coastal Contrasts around Lowestoft'
	),
	'/changing_lowestoft.html' => array(
		'title'	=> 'Memories and bygones',
		'link'	=> 'Changing Lowestoft'
	),
	'/cooperative_pride_capability.html' => array(
		'title'	=> 'Co-operative Wholesale Society - Canning and Preserved Food Factories - Lowestoft',
		'link'	=> 'Co-operative Pride and Capability'
	),
	'/dockside_delights.html' => array(
		'title'	=> 'Dock, Harbour and Seaside Scenes by the Celebrated Lowestoft Photographer Ernest Graystone',
		'link'	=> 'Dockside Delights'
	),
	'/greetings_from_lowestoft.html' => array(
		'title'	=> 'A picture book of old postcards and photographs',
		'link'	=> 'Greetings From Lowestoft'
	),
	'/herrings_drifters_prunier_trophy.html' => array(
		'title'	=> 'Aspects of the vanished herring fishing industry at Great Yarmouth, Lowestoft and Southwold',
		'link'	=> 'Herrings, Drifters and the Prunier Trophy'
	),
	'/lowestoft_antiquity.html' => array(
		'title'	=> 'A Picture Book of Once Familiar Scenes',
		'link'	=> 'Lowestoft Antiquity'
	),
	'/lowestoft_corporation_transport.html' => array(
		'title'	=> 'Bygone Town Scenes',
		'link'	=> 'Lowestoft Corporation Transport'
	),
	'/lowestoft_fishing_vessels.html' => array(
		'title'	=> 'Wrecked, Sunk and Missing Vessels of the Lowestoft Fleet',
		'link'	=> 'Lowestoft Fishing Vessels Remembered 1939 - 1991'
	),
	'/rails_to_the_coast.html' => array(
		'title'	=> 'East Anglian Seaside Stations, Sheds and Rail Links-Great Yarmouth and Lowestoft',
		'link'	=> 'Rails To The Coast'
	),
	'/railways_of_suffolk.html' => array(
		'title'	=> 'The county\'s rail network',
		'link'	=> 'Railways Of Suffolk'
	),
	'/boston_putford.html' => array(
		'title'	=> 'Fishing and Offshore Support from Great Yarmouth and Lowestoft',
		'link'	=> 'The Boston Putford Story'
	),
	'/the_lowestoft_train.html' => array(
		'title'	=> 'The railway at Lowestoft and scenes on the lines to Norwich, Ipswich and Great Yarmouth',
		'link'	=> 'The Lowestoft Train'
	),
	'/the_yarmouth_train.html' => array(
		'title'	=> 'The Railway at Gt. Yarmouth and scenes on the lines to Norwich, Lowestoft, Melton Constable and Ipswich',
		'link'	=> 'The Yarmouth Train'
	),
	'/about_author.html' => array(
		'title'	=> 'Malcolm R. White - Author and publisher of Coastal and Maritime books',
		'link'	=> 'About The Author'
	),
	'/ordering_and_contact_details.html' => array(
		'title'	=> 'All books mentioned on this web site are available from Coastal Publications',
		'link'	=> 'Ordering & Contact Details'
	),
	'/' => array(
		'title'	=> 'Home',
		'link'	=> 'Home'
	)
);
?>

<div id="menu">
	<ul>
		<?php
		foreach ($pages as $url => $page) {
			$selected = ($_SERVER['REQUEST_URI'] == $url ? ' class="selected"' : '');
			echo '<li' . $selected . '><a href="' . $url . '" title="' . utf8($page['title']) . '">' . utf8($page['link']) . '</a></li>' . PHP_EOL;
		}
		?>
	</ul>
</div>
