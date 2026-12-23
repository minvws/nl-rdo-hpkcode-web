<?php

$version = '2021122302';	

$mapping = [
  'COVID-19 VACCIN PFIZER INJVLST 0,3ML' => [
    'vp' => '1119349007',    # SARS-CoV-2 mRNA vaccine
    'mp' => 'EU/1/20/1528',  # Comirnaty
    'ma' => 'ORG-100030215',  # Biontech Manufacturing GmbH
    'total_doses' => 2,
  ],
  'COVID-19 VACCIN PFIZER INJVLST 0,2ML' => [
    'vp' => '1119349007',    # SARS-CoV-2 mRNA vaccine
    'mp' => 'EU/1/20/1528',  # Comirnaty
    'ma' => 'ORG-100030215',  # Biontech Manufacturing GmbH
    'total_doses' => 2,
  ],
  'COVID-19 VACCIN MODERNA INJVLST 0,5ML' => [
    'vp' => '1119349007',    # SARS-CoV-2 mRNA vaccine
    'mp' => 'EU/1/20/1507',  # COVID-19 Vaccine Moderna
    'ma' => 'ORG-100031184', # Moderna Biotech Spain S.L.
    'total_doses' => 2,
  ],
  'COVID-19 VACCIN MODERNA INJVLST 0,25ML' => [
    'vp' => '1119349007',    # SARS-CoV-2 mRNA vaccine
    'mp' => 'EU/1/20/1507',  # COVID-19 Vaccine Moderna
    'ma' => 'ORG-100031184', # Moderna Biotech Spain S.L.
    'total_doses' => 2,
  ],
  'COVID-19 VACCIN ASTRAZENECA INJVLST' => [
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'EU/1/21/1529',  # Vaxzevria
    'ma' => 'ORG-100001699', # AstraZeneca AB
    'total_doses' => 2,
  ],
  'COVID-19 VACCIN JANSSEN INJVLST 0,5ML' => [ 
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'EU/1/20/1525',  # COVID-19 Vaccine Janssen
    'ma' => 'ORG-100001417', # Janssen-Cilag International
    'total_doses' => 1,
  ],
  'COVID-19 TRIAL VACCIN JANSSEN INJVLST 0,5ML HB' => [ 
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'EU/1/20/1525',  # COVID-19 Vaccine Janssen
    'ma' => 'ORG-100001417', # Janssen-Cilag International
    'total_doses' => 1,
  ],
  'COVID-19 TRIAL VACCIN AKS-452 INJVLST 0,5ML SC VB' => [
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'NL:AKS-452-VB', # Trial with full protection
    'ma' => 'NL:AKS',
    'total_doses' => 1,  
  ],
  'COVID-19 TRIAL VACCIN AKS-452 INJVLST 0,5ML SC HB' => [
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'NL:AKS-452-HB', # Trial with half protection
    'ma' => 'NL:AKS',
    'total_doses' => 1,
  ],
  'COVID-19 TRIAL VACCIN JANSSEN INJVLST 0,5ML HB' => [
    'vp' => 'J07BX03',       # covid-19 vaccines
    'mp' => 'NL:AKS-452-HB', # Trial with half protection
    'ma' => 'NL:AKS',
    'total_doses' => 1,
  ]
];

$experimentalBatches = [
	'ER7449',
	'ET3620',
	'EW2239',
	'4382518',
	'4382517',
	'4381037',
	'4381587',
];


if (isset($_SERVER['HTTP_ACCEPT']) && $_SERVER['HTTP_ACCEPT'] === 'text/csv') {
	header('Content-type: text/csv');
	echo file_get_contents('covid_producten_batchnummers.csv');
	exit;
} 

$data = [];
$fields = [
	'hpk_code', 'product_name', 'lot_number', 'entry_date', 'expiration_date'
];

if (($handle = fopen('covid_producten_batchnummers.csv', 'r')) !== FALSE) {
    while (($row = fgetcsv($handle, 1000, ';')) !== FALSE) {
        $num = count($row);
	$entry = [];

	if (count($row) > 2 && in_array($row[2], $experimentalBatches)) {
		continue;
	}

	if (is_string($row)) {
		continue;
	}


	for ($c=0; $c < $num; $c++) {
		$item = $row[$c];
		if ($c > 2) {
		    $item = date('Y-m-d', strtotime($item));
		}
		$entry[$fields[$c]] = $item;	
        }
	if (array_key_exists('product_name', $entry)) {
	$entry = array_merge($entry, $mapping[$entry['product_name']]);
	}

	$data[] = $entry;
	
    }
    fclose($handle);
}

foreach($data as $key => $value) {
	## TODO fix lege regels!!
	if (is_null($value)) {
		unset($data[$key]);
	}
}

header('Content-Type: application/json');
echo json_encode([
	'version' => $version,
	'hpk_codes' => $data
]);
