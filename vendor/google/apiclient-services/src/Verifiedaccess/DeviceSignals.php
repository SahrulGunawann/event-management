<?php


namespace Google\Service\Verifiedaccess;

class DeviceSignals extends \Google\Collection
{
  
  public const DISK_ENCRYPTION_DISK_ENCRYPTION_UNSPECIFIED = 'DISK_ENCRYPTION_UNSPECIFIED';
  
  public const DISK_ENCRYPTION_DISK_ENCRYPTION_UNKNOWN = 'DISK_ENCRYPTION_UNKNOWN';
  
  public const DISK_ENCRYPTION_DISK_ENCRYPTION_DISABLED = 'DISK_ENCRYPTION_DISABLED';
  
  public const DISK_ENCRYPTION_DISK_ENCRYPTION_ENCRYPTED = 'DISK_ENCRYPTION_ENCRYPTED';
  
  public const OPERATING_SYSTEM_OPERATING_SYSTEM_UNSPECIFIED = 'OPERATING_SYSTEM_UNSPECIFIED';
  
  public const OPERATING_SYSTEM_CHROME_OS = 'CHROME_OS';
  
  public const OPERATING_SYSTEM_CHROMIUM_OS = 'CHROMIUM_OS';
  
  public const OPERATING_SYSTEM_WINDOWS = 'WINDOWS';
  
  public const OPERATING_SYSTEM_MAC_OS_X = 'MAC_OS_X';
  
  public const OPERATING_SYSTEM_LINUX = 'LINUX';
  
  public const OS_FIREWALL_OS_FIREWALL_UNSPECIFIED = 'OS_FIREWALL_UNSPECIFIED';
  
  public const OS_FIREWALL_OS_FIREWALL_UNKNOWN = 'OS_FIREWALL_UNKNOWN';
  
  public const OS_FIREWALL_OS_FIREWALL_DISABLED = 'OS_FIREWALL_DISABLED';
  
  public const OS_FIREWALL_OS_FIREWALL_ENABLED = 'OS_FIREWALL_ENABLED';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PASSWORD_PROTECTION_WARNING_TRIGGER_UNSPECIFIED = 'PASSWORD_PROTECTION_WARNING_TRIGGER_UNSPECIFIED';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_POLICY_UNSET = 'POLICY_UNSET';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PASSWORD_PROTECTION_OFF = 'PASSWORD_PROTECTION_OFF';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PASSWORD_REUSE = 'PASSWORD_REUSE';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PHISHING_REUSE = 'PHISHING_REUSE';
  
  public const REALTIME_URL_CHECK_MODE_REALTIME_URL_CHECK_MODE_UNSPECIFIED = 'REALTIME_URL_CHECK_MODE_UNSPECIFIED';
  
  public const REALTIME_URL_CHECK_MODE_REALTIME_URL_CHECK_MODE_DISABLED = 'REALTIME_URL_CHECK_MODE_DISABLED';
  
  public const REALTIME_URL_CHECK_MODE_REALTIME_URL_CHECK_MODE_ENABLED_MAIN_FRAME = 'REALTIME_URL_CHECK_MODE_ENABLED_MAIN_FRAME';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_SAFE_BROWSING_PROTECTION_LEVEL_UNSPECIFIED = 'SAFE_BROWSING_PROTECTION_LEVEL_UNSPECIFIED';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_INACTIVE = 'INACTIVE';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_STANDARD = 'STANDARD';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_ENHANCED = 'ENHANCED';
  
  public const SCREEN_LOCK_SECURED_SCREEN_LOCK_SECURED_UNSPECIFIED = 'SCREEN_LOCK_SECURED_UNSPECIFIED';
  
  public const SCREEN_LOCK_SECURED_SCREEN_LOCK_SECURED_UNKNOWN = 'SCREEN_LOCK_SECURED_UNKNOWN';
  
  public const SCREEN_LOCK_SECURED_SCREEN_LOCK_SECURED_DISABLED = 'SCREEN_LOCK_SECURED_DISABLED';
  
  public const SCREEN_LOCK_SECURED_SCREEN_LOCK_SECURED_ENABLED = 'SCREEN_LOCK_SECURED_ENABLED';
  
  public const SECURE_BOOT_MODE_SECURE_BOOT_MODE_UNSPECIFIED = 'SECURE_BOOT_MODE_UNSPECIFIED';
  
  public const SECURE_BOOT_MODE_SECURE_BOOT_MODE_UNKNOWN = 'SECURE_BOOT_MODE_UNKNOWN';
  
  public const SECURE_BOOT_MODE_SECURE_BOOT_MODE_DISABLED = 'SECURE_BOOT_MODE_DISABLED';
  
  public const SECURE_BOOT_MODE_SECURE_BOOT_MODE_ENABLED = 'SECURE_BOOT_MODE_ENABLED';
  
  public const TRIGGER_TRIGGER_UNSPECIFIED = 'TRIGGER_UNSPECIFIED';
  
  public const TRIGGER_TRIGGER_BROWSER_NAVIGATION = 'TRIGGER_BROWSER_NAVIGATION';
  
  public const TRIGGER_TRIGGER_LOGIN_SCREEN = 'TRIGGER_LOGIN_SCREEN';
  protected $collection_key = 'systemDnsServers';
  
  public $allowScreenLock;
  protected $antivirusType = Antivirus::class;
  protected $antivirusDataType = '';
  
  public $browserVersion;
  
  public $builtInDnsClientEnabled;
  
  public $chromeRemoteDesktopAppBlocked;
  protected $crowdStrikeAgentType = CrowdStrikeAgent::class;
  protected $crowdStrikeAgentDataType = '';
  
  public $deviceAffiliationIds;
  
  public $deviceEnrollmentDomain;
  
  public $deviceManufacturer;
  
  public $deviceModel;
  
  public $diskEncryption;
  
  public $displayName;
  
  public $hostname;
  
  public $imei;
  
  public $macAddresses;
  
  public $meid;
  
  public $operatingSystem;
  
  public $osFirewall;
  
  public $osVersion;
  
  public $passwordProtectionWarningTrigger;
  
  public $profileAffiliationIds;
  
  public $profileEnrollmentDomain;
  
  public $realtimeUrlCheckMode;
  
  public $safeBrowsingProtectionLevel;
  
  public $screenLockSecured;
  
  public $secureBootMode;
  
  public $serialNumber;
  
  public $siteIsolationEnabled;
  
  public $systemDnsServers;
  
  public $thirdPartyBlockingEnabled;
  
  public $trigger;
  
  public $windowsMachineDomain;
  
  public $windowsUserDomain;

  
  public function setAllowScreenLock($allowScreenLock)
  {
    $this->allowScreenLock = $allowScreenLock;
  }
  
  public function getAllowScreenLock()
  {
    return $this->allowScreenLock;
  }
  
  public function setAntivirus(Antivirus $antivirus)
  {
    $this->antivirus = $antivirus;
  }
  
  public function getAntivirus()
  {
    return $this->antivirus;
  }
  
  public function setBrowserVersion($browserVersion)
  {
    $this->browserVersion = $browserVersion;
  }
  
  public function getBrowserVersion()
  {
    return $this->browserVersion;
  }
  
  public function setBuiltInDnsClientEnabled($builtInDnsClientEnabled)
  {
    $this->builtInDnsClientEnabled = $builtInDnsClientEnabled;
  }
  
  public function getBuiltInDnsClientEnabled()
  {
    return $this->builtInDnsClientEnabled;
  }
  
  public function setChromeRemoteDesktopAppBlocked($chromeRemoteDesktopAppBlocked)
  {
    $this->chromeRemoteDesktopAppBlocked = $chromeRemoteDesktopAppBlocked;
  }
  
  public function getChromeRemoteDesktopAppBlocked()
  {
    return $this->chromeRemoteDesktopAppBlocked;
  }
  
  public function setCrowdStrikeAgent(CrowdStrikeAgent $crowdStrikeAgent)
  {
    $this->crowdStrikeAgent = $crowdStrikeAgent;
  }
  
  public function getCrowdStrikeAgent()
  {
    return $this->crowdStrikeAgent;
  }
  
  public function setDeviceAffiliationIds($deviceAffiliationIds)
  {
    $this->deviceAffiliationIds = $deviceAffiliationIds;
  }
  
  public function getDeviceAffiliationIds()
  {
    return $this->deviceAffiliationIds;
  }
  
  public function setDeviceEnrollmentDomain($deviceEnrollmentDomain)
  {
    $this->deviceEnrollmentDomain = $deviceEnrollmentDomain;
  }
  
  public function getDeviceEnrollmentDomain()
  {
    return $this->deviceEnrollmentDomain;
  }
  
  public function setDeviceManufacturer($deviceManufacturer)
  {
    $this->deviceManufacturer = $deviceManufacturer;
  }
  
  public function getDeviceManufacturer()
  {
    return $this->deviceManufacturer;
  }
  
  public function setDeviceModel($deviceModel)
  {
    $this->deviceModel = $deviceModel;
  }
  
  public function getDeviceModel()
  {
    return $this->deviceModel;
  }
  
  public function setDiskEncryption($diskEncryption)
  {
    $this->diskEncryption = $diskEncryption;
  }
  
  public function getDiskEncryption()
  {
    return $this->diskEncryption;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setImei($imei)
  {
    $this->imei = $imei;
  }
  
  public function getImei()
  {
    return $this->imei;
  }
  
  public function setMacAddresses($macAddresses)
  {
    $this->macAddresses = $macAddresses;
  }
  
  public function getMacAddresses()
  {
    return $this->macAddresses;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setOperatingSystem($operatingSystem)
  {
    $this->operatingSystem = $operatingSystem;
  }
  
  public function getOperatingSystem()
  {
    return $this->operatingSystem;
  }
  
  public function setOsFirewall($osFirewall)
  {
    $this->osFirewall = $osFirewall;
  }
  
  public function getOsFirewall()
  {
    return $this->osFirewall;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setPasswordProtectionWarningTrigger($passwordProtectionWarningTrigger)
  {
    $this->passwordProtectionWarningTrigger = $passwordProtectionWarningTrigger;
  }
  
  public function getPasswordProtectionWarningTrigger()
  {
    return $this->passwordProtectionWarningTrigger;
  }
  
  public function setProfileAffiliationIds($profileAffiliationIds)
  {
    $this->profileAffiliationIds = $profileAffiliationIds;
  }
  
  public function getProfileAffiliationIds()
  {
    return $this->profileAffiliationIds;
  }
  
  public function setProfileEnrollmentDomain($profileEnrollmentDomain)
  {
    $this->profileEnrollmentDomain = $profileEnrollmentDomain;
  }
  
  public function getProfileEnrollmentDomain()
  {
    return $this->profileEnrollmentDomain;
  }
  
  public function setRealtimeUrlCheckMode($realtimeUrlCheckMode)
  {
    $this->realtimeUrlCheckMode = $realtimeUrlCheckMode;
  }
  
  public function getRealtimeUrlCheckMode()
  {
    return $this->realtimeUrlCheckMode;
  }
  
  public function setSafeBrowsingProtectionLevel($safeBrowsingProtectionLevel)
  {
    $this->safeBrowsingProtectionLevel = $safeBrowsingProtectionLevel;
  }
  
  public function getSafeBrowsingProtectionLevel()
  {
    return $this->safeBrowsingProtectionLevel;
  }
  
  public function setScreenLockSecured($screenLockSecured)
  {
    $this->screenLockSecured = $screenLockSecured;
  }
  
  public function getScreenLockSecured()
  {
    return $this->screenLockSecured;
  }
  
  public function setSecureBootMode($secureBootMode)
  {
    $this->secureBootMode = $secureBootMode;
  }
  
  public function getSecureBootMode()
  {
    return $this->secureBootMode;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setSiteIsolationEnabled($siteIsolationEnabled)
  {
    $this->siteIsolationEnabled = $siteIsolationEnabled;
  }
  
  public function getSiteIsolationEnabled()
  {
    return $this->siteIsolationEnabled;
  }
  
  public function setSystemDnsServers($systemDnsServers)
  {
    $this->systemDnsServers = $systemDnsServers;
  }
  
  public function getSystemDnsServers()
  {
    return $this->systemDnsServers;
  }
  
  public function setThirdPartyBlockingEnabled($thirdPartyBlockingEnabled)
  {
    $this->thirdPartyBlockingEnabled = $thirdPartyBlockingEnabled;
  }
  
  public function getThirdPartyBlockingEnabled()
  {
    return $this->thirdPartyBlockingEnabled;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
  
  public function setWindowsMachineDomain($windowsMachineDomain)
  {
    $this->windowsMachineDomain = $windowsMachineDomain;
  }
  
  public function getWindowsMachineDomain()
  {
    return $this->windowsMachineDomain;
  }
  
  public function setWindowsUserDomain($windowsUserDomain)
  {
    $this->windowsUserDomain = $windowsUserDomain;
  }
  
  public function getWindowsUserDomain()
  {
    return $this->windowsUserDomain;
  }
}


class_alias(DeviceSignals::class, 'Google_Service_Verifiedaccess_DeviceSignals');
