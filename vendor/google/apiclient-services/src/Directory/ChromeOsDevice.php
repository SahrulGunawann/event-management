<?php


namespace Google\Service\Directory;

class ChromeOsDevice extends \Google\Collection
{
  
  public const CHROME_OS_TYPE_chromeOsTypeUnspecified = 'chromeOsTypeUnspecified';
  
  public const CHROME_OS_TYPE_chromeOsFlex = 'chromeOsFlex';
  
  public const CHROME_OS_TYPE_chromeOs = 'chromeOs';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UNSPECIFIED = 'DEPROVISION_REASON_UNSPECIFIED';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_SAME_MODEL_REPLACEMENT = 'DEPROVISION_REASON_SAME_MODEL_REPLACEMENT';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UPGRADE = 'DEPROVISION_REASON_UPGRADE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_DOMAIN_MOVE = 'DEPROVISION_REASON_DOMAIN_MOVE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_SERVICE_EXPIRATION = 'DEPROVISION_REASON_SERVICE_EXPIRATION';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_OTHER = 'DEPROVISION_REASON_OTHER';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_DIFFERENT_MODEL_REPLACEMENT = 'DEPROVISION_REASON_DIFFERENT_MODEL_REPLACEMENT';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_RETIRING_DEVICE = 'DEPROVISION_REASON_RETIRING_DEVICE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UPGRADE_TRANSFER = 'DEPROVISION_REASON_UPGRADE_TRANSFER';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_NOT_REQUIRED = 'DEPROVISION_REASON_NOT_REQUIRED';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_REPAIR_CENTER = 'DEPROVISION_REASON_REPAIR_CENTER';
  
  public const DEVICE_LICENSE_TYPE_deviceLicenseTypeUnspecified = 'deviceLicenseTypeUnspecified';
  
  public const DEVICE_LICENSE_TYPE_enterprise = 'enterprise';
  
  public const DEVICE_LICENSE_TYPE_enterpriseUpgrade = 'enterpriseUpgrade';
  
  public const DEVICE_LICENSE_TYPE_educationUpgrade = 'educationUpgrade';
  
  public const DEVICE_LICENSE_TYPE_education = 'education';
  
  public const DEVICE_LICENSE_TYPE_kioskUpgrade = 'kioskUpgrade';
  
  public const DEVICE_LICENSE_TYPE_enterpriseUpgradePerpetual = 'enterpriseUpgradePerpetual';
  
  public const DEVICE_LICENSE_TYPE_enterpriseUpgradeFixedTerm = 'enterpriseUpgradeFixedTerm';
  
  public const DEVICE_LICENSE_TYPE_educationUpgradePerpetual = 'educationUpgradePerpetual';
  
  public const DEVICE_LICENSE_TYPE_educationUpgradeFixedTerm = 'educationUpgradeFixedTerm';
  
  public const OS_VERSION_COMPLIANCE_complianceUnspecified = 'complianceUnspecified';
  
  public const OS_VERSION_COMPLIANCE_compliant = 'compliant';
  
  public const OS_VERSION_COMPLIANCE_pending = 'pending';
  
  public const OS_VERSION_COMPLIANCE_notCompliant = 'notCompliant';
  protected $collection_key = 'systemRamFreeReports';
  protected $activeTimeRangesType = ChromeOsDeviceActiveTimeRanges::class;
  protected $activeTimeRangesDataType = 'array';
  
  public $annotatedAssetId;
  
  public $annotatedLocation;
  
  public $annotatedUser;
  
  public $autoUpdateExpiration;
  
  public $autoUpdateThrough;
  protected $backlightInfoType = BacklightInfo::class;
  protected $backlightInfoDataType = 'array';
  protected $bluetoothAdapterInfoType = BluetoothAdapterInfo::class;
  protected $bluetoothAdapterInfoDataType = 'array';
  
  public $bootMode;
  
  public $chromeOsType;
  protected $cpuInfoType = ChromeOsDeviceCpuInfo::class;
  protected $cpuInfoDataType = 'array';
  protected $cpuStatusReportsType = ChromeOsDeviceCpuStatusReports::class;
  protected $cpuStatusReportsDataType = 'array';
  
  public $deprovisionReason;
  protected $deviceFilesType = ChromeOsDeviceDeviceFiles::class;
  protected $deviceFilesDataType = 'array';
  
  public $deviceId;
  
  public $deviceLicenseType;
  protected $diskSpaceUsageType = ByteUsage::class;
  protected $diskSpaceUsageDataType = '';
  protected $diskVolumeReportsType = ChromeOsDeviceDiskVolumeReports::class;
  protected $diskVolumeReportsDataType = 'array';
  
  public $dockMacAddress;
  
  public $etag;
  
  public $ethernetMacAddress;
  
  public $ethernetMacAddress0;
  
  public $extendedSupportEligible;
  
  public $extendedSupportEnabled;
  
  public $extendedSupportStart;
  protected $fanInfoType = FanInfo::class;
  protected $fanInfoDataType = 'array';
  
  public $firmwareVersion;
  
  public $firstEnrollmentTime;
  
  public $kind;
  
  public $lastDeprovisionTimestamp;
  
  public $lastEnrollmentTime;
  protected $lastKnownNetworkType = ChromeOsDeviceLastKnownNetwork::class;
  protected $lastKnownNetworkDataType = 'array';
  
  public $lastSync;
  
  public $macAddress;
  
  public $manufactureDate;
  
  public $meid;
  
  public $model;
  
  public $notes;
  
  public $orderNumber;
  
  public $orgUnitId;
  
  public $orgUnitPath;
  protected $osUpdateStatusType = OsUpdateStatus::class;
  protected $osUpdateStatusDataType = '';
  
  public $osVersion;
  
  public $osVersionCompliance;
  
  public $platformVersion;
  protected $recentUsersType = ChromeOsDeviceRecentUsers::class;
  protected $recentUsersDataType = 'array';
  protected $screenshotFilesType = ChromeOsDeviceScreenshotFiles::class;
  protected $screenshotFilesDataType = 'array';
  
  public $serialNumber;
  
  public $status;
  
  public $supportEndDate;
  protected $systemRamFreeReportsType = ChromeOsDeviceSystemRamFreeReports::class;
  protected $systemRamFreeReportsDataType = 'array';
  
  public $systemRamTotal;
  protected $tpmVersionInfoType = ChromeOsDeviceTpmVersionInfo::class;
  protected $tpmVersionInfoDataType = '';
  
  public $willAutoRenew;

  
  public function setActiveTimeRanges($activeTimeRanges)
  {
    $this->activeTimeRanges = $activeTimeRanges;
  }
  
  public function getActiveTimeRanges()
  {
    return $this->activeTimeRanges;
  }
  
  public function setAnnotatedAssetId($annotatedAssetId)
  {
    $this->annotatedAssetId = $annotatedAssetId;
  }
  
  public function getAnnotatedAssetId()
  {
    return $this->annotatedAssetId;
  }
  
  public function setAnnotatedLocation($annotatedLocation)
  {
    $this->annotatedLocation = $annotatedLocation;
  }
  
  public function getAnnotatedLocation()
  {
    return $this->annotatedLocation;
  }
  
  public function setAnnotatedUser($annotatedUser)
  {
    $this->annotatedUser = $annotatedUser;
  }
  
  public function getAnnotatedUser()
  {
    return $this->annotatedUser;
  }
  
  public function setAutoUpdateExpiration($autoUpdateExpiration)
  {
    $this->autoUpdateExpiration = $autoUpdateExpiration;
  }
  
  public function getAutoUpdateExpiration()
  {
    return $this->autoUpdateExpiration;
  }
  
  public function setAutoUpdateThrough($autoUpdateThrough)
  {
    $this->autoUpdateThrough = $autoUpdateThrough;
  }
  
  public function getAutoUpdateThrough()
  {
    return $this->autoUpdateThrough;
  }
  
  public function setBacklightInfo($backlightInfo)
  {
    $this->backlightInfo = $backlightInfo;
  }
  
  public function getBacklightInfo()
  {
    return $this->backlightInfo;
  }
  
  public function setBluetoothAdapterInfo($bluetoothAdapterInfo)
  {
    $this->bluetoothAdapterInfo = $bluetoothAdapterInfo;
  }
  
  public function getBluetoothAdapterInfo()
  {
    return $this->bluetoothAdapterInfo;
  }
  
  public function setBootMode($bootMode)
  {
    $this->bootMode = $bootMode;
  }
  
  public function getBootMode()
  {
    return $this->bootMode;
  }
  
  public function setChromeOsType($chromeOsType)
  {
    $this->chromeOsType = $chromeOsType;
  }
  
  public function getChromeOsType()
  {
    return $this->chromeOsType;
  }
  
  public function setCpuInfo($cpuInfo)
  {
    $this->cpuInfo = $cpuInfo;
  }
  
  public function getCpuInfo()
  {
    return $this->cpuInfo;
  }
  
  public function setCpuStatusReports($cpuStatusReports)
  {
    $this->cpuStatusReports = $cpuStatusReports;
  }
  
  public function getCpuStatusReports()
  {
    return $this->cpuStatusReports;
  }
  
  public function setDeprovisionReason($deprovisionReason)
  {
    $this->deprovisionReason = $deprovisionReason;
  }
  
  public function getDeprovisionReason()
  {
    return $this->deprovisionReason;
  }
  
  public function setDeviceFiles($deviceFiles)
  {
    $this->deviceFiles = $deviceFiles;
  }
  
  public function getDeviceFiles()
  {
    return $this->deviceFiles;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceLicenseType($deviceLicenseType)
  {
    $this->deviceLicenseType = $deviceLicenseType;
  }
  
  public function getDeviceLicenseType()
  {
    return $this->deviceLicenseType;
  }
  
  public function setDiskSpaceUsage(ByteUsage $diskSpaceUsage)
  {
    $this->diskSpaceUsage = $diskSpaceUsage;
  }
  
  public function getDiskSpaceUsage()
  {
    return $this->diskSpaceUsage;
  }
  
  public function setDiskVolumeReports($diskVolumeReports)
  {
    $this->diskVolumeReports = $diskVolumeReports;
  }
  
  public function getDiskVolumeReports()
  {
    return $this->diskVolumeReports;
  }
  
  public function setDockMacAddress($dockMacAddress)
  {
    $this->dockMacAddress = $dockMacAddress;
  }
  
  public function getDockMacAddress()
  {
    return $this->dockMacAddress;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEthernetMacAddress($ethernetMacAddress)
  {
    $this->ethernetMacAddress = $ethernetMacAddress;
  }
  
  public function getEthernetMacAddress()
  {
    return $this->ethernetMacAddress;
  }
  
  public function setEthernetMacAddress0($ethernetMacAddress0)
  {
    $this->ethernetMacAddress0 = $ethernetMacAddress0;
  }
  
  public function getEthernetMacAddress0()
  {
    return $this->ethernetMacAddress0;
  }
  
  public function setExtendedSupportEligible($extendedSupportEligible)
  {
    $this->extendedSupportEligible = $extendedSupportEligible;
  }
  
  public function getExtendedSupportEligible()
  {
    return $this->extendedSupportEligible;
  }
  
  public function setExtendedSupportEnabled($extendedSupportEnabled)
  {
    $this->extendedSupportEnabled = $extendedSupportEnabled;
  }
  
  public function getExtendedSupportEnabled()
  {
    return $this->extendedSupportEnabled;
  }
  
  public function setExtendedSupportStart($extendedSupportStart)
  {
    $this->extendedSupportStart = $extendedSupportStart;
  }
  
  public function getExtendedSupportStart()
  {
    return $this->extendedSupportStart;
  }
  
  public function setFanInfo($fanInfo)
  {
    $this->fanInfo = $fanInfo;
  }
  
  public function getFanInfo()
  {
    return $this->fanInfo;
  }
  
  public function setFirmwareVersion($firmwareVersion)
  {
    $this->firmwareVersion = $firmwareVersion;
  }
  
  public function getFirmwareVersion()
  {
    return $this->firmwareVersion;
  }
  
  public function setFirstEnrollmentTime($firstEnrollmentTime)
  {
    $this->firstEnrollmentTime = $firstEnrollmentTime;
  }
  
  public function getFirstEnrollmentTime()
  {
    return $this->firstEnrollmentTime;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastDeprovisionTimestamp($lastDeprovisionTimestamp)
  {
    $this->lastDeprovisionTimestamp = $lastDeprovisionTimestamp;
  }
  
  public function getLastDeprovisionTimestamp()
  {
    return $this->lastDeprovisionTimestamp;
  }
  
  public function setLastEnrollmentTime($lastEnrollmentTime)
  {
    $this->lastEnrollmentTime = $lastEnrollmentTime;
  }
  
  public function getLastEnrollmentTime()
  {
    return $this->lastEnrollmentTime;
  }
  
  public function setLastKnownNetwork($lastKnownNetwork)
  {
    $this->lastKnownNetwork = $lastKnownNetwork;
  }
  
  public function getLastKnownNetwork()
  {
    return $this->lastKnownNetwork;
  }
  
  public function setLastSync($lastSync)
  {
    $this->lastSync = $lastSync;
  }
  
  public function getLastSync()
  {
    return $this->lastSync;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
  
  public function setManufactureDate($manufactureDate)
  {
    $this->manufactureDate = $manufactureDate;
  }
  
  public function getManufactureDate()
  {
    return $this->manufactureDate;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setOrderNumber($orderNumber)
  {
    $this->orderNumber = $orderNumber;
  }
  
  public function getOrderNumber()
  {
    return $this->orderNumber;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
  
  public function setOrgUnitPath($orgUnitPath)
  {
    $this->orgUnitPath = $orgUnitPath;
  }
  
  public function getOrgUnitPath()
  {
    return $this->orgUnitPath;
  }
  
  public function setOsUpdateStatus(OsUpdateStatus $osUpdateStatus)
  {
    $this->osUpdateStatus = $osUpdateStatus;
  }
  
  public function getOsUpdateStatus()
  {
    return $this->osUpdateStatus;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setOsVersionCompliance($osVersionCompliance)
  {
    $this->osVersionCompliance = $osVersionCompliance;
  }
  
  public function getOsVersionCompliance()
  {
    return $this->osVersionCompliance;
  }
  
  public function setPlatformVersion($platformVersion)
  {
    $this->platformVersion = $platformVersion;
  }
  
  public function getPlatformVersion()
  {
    return $this->platformVersion;
  }
  
  public function setRecentUsers($recentUsers)
  {
    $this->recentUsers = $recentUsers;
  }
  
  public function getRecentUsers()
  {
    return $this->recentUsers;
  }
  
  public function setScreenshotFiles($screenshotFiles)
  {
    $this->screenshotFiles = $screenshotFiles;
  }
  
  public function getScreenshotFiles()
  {
    return $this->screenshotFiles;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSupportEndDate($supportEndDate)
  {
    $this->supportEndDate = $supportEndDate;
  }
  
  public function getSupportEndDate()
  {
    return $this->supportEndDate;
  }
  
  public function setSystemRamFreeReports($systemRamFreeReports)
  {
    $this->systemRamFreeReports = $systemRamFreeReports;
  }
  
  public function getSystemRamFreeReports()
  {
    return $this->systemRamFreeReports;
  }
  
  public function setSystemRamTotal($systemRamTotal)
  {
    $this->systemRamTotal = $systemRamTotal;
  }
  
  public function getSystemRamTotal()
  {
    return $this->systemRamTotal;
  }
  
  public function setTpmVersionInfo(ChromeOsDeviceTpmVersionInfo $tpmVersionInfo)
  {
    $this->tpmVersionInfo = $tpmVersionInfo;
  }
  
  public function getTpmVersionInfo()
  {
    return $this->tpmVersionInfo;
  }
  
  public function setWillAutoRenew($willAutoRenew)
  {
    $this->willAutoRenew = $willAutoRenew;
  }
  
  public function getWillAutoRenew()
  {
    return $this->willAutoRenew;
  }
}


class_alias(ChromeOsDevice::class, 'Google_Service_Directory_ChromeOsDevice');
