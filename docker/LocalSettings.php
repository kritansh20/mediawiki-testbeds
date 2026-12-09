<?php
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

require_once "$IP/includes/PlatformSettings.php";

$wgEnableJavaScriptTest = false;

$wgSitename = "MediaWiki";
$wgMetaNamespace = "Project";
$wgScriptPath = "/w";
$wgServer = getenv( 'MW_SERVER' ) ?: ( getenv( 'RENDER_EXTERNAL_URL' ) ?: WebRequest::detectServer( true ) );
$wgResourceBasePath = $wgScriptPath;
$wgLogos = [
	'1x' => "$wgResourceBasePath/resources/assets/change-your-logo.svg",
	'icon' => "$wgResourceBasePath/resources/assets/change-your-logo-icon.svg",
];

$wgEnableEmail = true;
$wgEnableUserEmail = true;
$wgEmergencyContact = "";
$wgEnotifUserTalk = false;
$wgEnotifWatchlist = false;
$wgEmailAuthentication = true;

$wgDBtype = "sqlite";
$wgDBserver = "";
$wgDBname = "my_wiki";
$wgDBuser = "";
$wgDBpassword = "";
$wgSQLiteDataDir = "/var/www/html/w/cache/sqlite";
$wgObjectCaches[CACHE_DB] = [
	'class' => SqlBagOStuff::class,
	'loggroup' => 'SQLBagOStuff',
	'server' => [
		'type' => 'sqlite',
		'dbname' => 'wikicache',
		'tablePrefix' => '',
		'variables' => [ 'synchronous' => 'NORMAL' ],
		'dbDirectory' => $wgSQLiteDataDir,
		'trxMode' => 'IMMEDIATE',
		'flags' => 0
	]
];
$wgLocalisationCacheConf['storeServer'] = [
	'type' => 'sqlite',
	'dbname' => "{$wgDBname}_l10n_cache",
	'tablePrefix' => '',
	'variables' => [ 'synchronous' => 'NORMAL' ],
	'dbDirectory' => $wgSQLiteDataDir,
	'trxMode' => 'IMMEDIATE',
	'flags' => 0
];
$wgJobTypeConf['default'] = [
	'class' => 'JobQueueDB',
	'claimTTL' => 3600,
	'server' => [
		'type' => 'sqlite',
		'dbname' => "{$wgDBname}_jobqueue",
		'tablePrefix' => '',
		'variables' => [ 'synchronous' => 'NORMAL' ],
		'dbDirectory' => $wgSQLiteDataDir,
		'trxMode' => 'IMMEDIATE',
		'flags' => 0
	]
];
$wgSharedTables[] = "actor";

$wgMainCacheType = CACHE_ACCEL;
$wgMemCachedServers = [];

$wgEnableUploads = true;
$wgUseImageMagick = true;
$wgImageMagickConvertCommand = "/usr/bin/convert";
$wgUseInstantCommons = false;
$wgPingback = false;

$wgLanguageCode = "en";
$wgLocaltimezone = "UTC";
$wgCacheDirectory = "$IP/cache";

$wgSecretKey = getenv( 'MW_SECRET_KEY' ) ?: 'build-time-placeholder-secret-not-for-serving-0000000000000000';
$wgAuthenticationTokenVersion = "1";
$wgUpgradeKey = getenv( 'MW_UPGRADE_KEY' ) ?: 'disabled';

$wgRightsPage = "";
$wgRightsUrl = "";
$wgRightsText = "";
$wgRightsIcon = "";
$wgDiff3 = "/usr/bin/diff3";

$wgJobRunRate = 1;

$wgDebugLogGroups['exception'] = 'php://stderr';
$wgDebugLogGroups['error'] = 'php://stderr';
$wgDebugLogGroups['fatal'] = 'php://stderr';

wfLoadSkin( 'Vector' );
$wgDefaultSkin = 'vector-2022';

wfLoadExtension( 'TextExtracts' );
wfLoadExtension( 'PageImages' );
wfLoadExtension( 'Popups' );
wfLoadExtension( 'EventLogging' );
wfLoadExtension( 'CentralNotice' );

$wgNoticeInfrastructure = true;
$wgNoticeProject = 'wikipedia';
$wgNoticeProjects = [ 'wikipedia' ];
$wgCentralHost = $wgServer;
$wgCentralDBname = $wgDBname;
$wgCentralSelectedBannerDispatcher = "$wgServer$wgScriptPath/index.php/Special:BannerLoader";
$wgCentralNoticeGeoIPBackgroundLookupModule = false;
