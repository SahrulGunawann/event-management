<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1Device extends \Google\Collection
{
  
  public const COMPROMISED_STATE_COMPROMISED_STATE_UNSPECIFIED = 'COMPROMISED_STATE_UNSPECIFIED';
  
  public const COMPROMISED_STATE_COMPROMISED = 'COMPROMISED';
  
  public const COMPROMISED_STATE_UNCOMPROMISED = 'UNCOMPROMISED';
  
  public const DEVICE_TYPE_DEVICE_TYPE_UNSPECIFIED = 'DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_ANDROID = 'ANDROID';
  
  public const DEVICE_TYPE_IOS = 'IOS';
  
  public const DEVICE_TYPE_GOOGLE_SYNC = 'GOOGLE_SYNC';
  
  public const DEVICE_TYPE_WINDOWS = 'WINDOWS';
  
  public const DEVICE_TYPE_MAC_OS = 'MAC_OS';
  
  public const DEVICE_TYPE_LINUX = 'LINUX';
  
  public const DEVICE_TYPE_CHROME_OS = 'CHROME_OS';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_UNSPECIFIED = 'ENCRYPTION_STATE_UNSPECIFIED';
  
  public const ENCRYPTION_STATE_UNSUPPORTED_BY_DEVICE = 'UNSUPPORTED_BY_DEVICE';
  
  public const ENCRYPTION_STATE_ENCRYPTED = 'ENCRYPTED';
  
  public const ENCRYPTION_STATE_NOT_ENCRYPTED = 'NOT_ENCRYPTED';
  
  public const MANAGEMENT_STATE_MANAGEMENT_STATE_UNSPECIFIED = 'MANAGEMENT_STATE_UNSPECIFIED';
  
  public const MANAGEMENT_STATE_APPROVED = 'APPROVED';
  
  public const MANAGEMENT_STATE_BLOCKED = 'BLOCKED';
  
  public const MANAGEMENT_STATE_PENDING = 'PENDING';
  
  public const MANAGEMENT_STATE_UNPROVISIONED = 'UNPROVISIONED';
  
  public const MANAGEMENT_STATE_WIPING = 'WIPING';
  
  public const MANAGEMENT_STATE_WIPED = 'WIPED';
  
  public const OWNER_TYPE_DEVICE_OWNERSHIP_UNSPECIFIED = 'DEVICE_OWNERSHIP_UNSPECIFIED';
  
  public const OWNER_TYPE_COMPANY = 'COMPANY';
  
  public const OWNER_TYPE_BYOD = 'BYOD';
  protected $collection_key = 'wifiMacAddresses';
  protected $androidSpecificAttributesType = GoogleAppsCloudidentityDevicesV1AndroidAttributes::class;
  protected $androidSpecificAttributesDataType = '';
  
  public $assetTag;
  
  public $basebandVersion;
  
  public $bootloaderVersion;
  
  public $brand;
  
  public $buildNumber;
  
  public $compromisedState;
  
  public $createTime;
  
  public $deviceId;
  
  public $deviceType;
  
  public $enabledDeveloperOptions;
  
  public $enabledUsbDebugging;
  
  public $encryptionState;
  protected $endpointVerificationSpecificAttributesType = GoogleAppsCloudidentityDevicesV1EndpointVerificationSpecificAttributes::class;
  protected $endpointVerificationSpecificAttributesDataType = '';
  
  public $hostname;
  
  public $imei;
  
  public $kernelVersion;
  
  public $lastSyncTime;
  
  public $managementState;
  
  public $manufacturer;
  
  public $meid;
  
  public $model;
  
  public $name;
  
  public $networkOperator;
  
  public $osVersion;
  
  public $otherAccounts;
  
  public $ownerType;
  
  public $releaseVersion;
  
  public $securityPatchTime;
  
  public $serialNumber;
  
  public $unifiedDeviceId;
  
  public $wifiMacAddresses;

  
  public function setAndroidSpecificAttributes(GoogleAppsCloudidentityDevicesV1AndroidAttributes $androidSpecificAttributes)
  {
    $this->androidSpecificAttributes = $androidSpecificAttributes;
  }
  
  public function getAndroidSpecificAttributes()
  {
    return $this->androidSpecificAttributes;
  }
  
  public function setAssetTag($assetTag)
  {
    $this->assetTag = $assetTag;
  }
  
  public function getAssetTag()
  {
    return $this->assetTag;
  }
  
  public function setBasebandVersion($basebandVersion)
  {
    $this->basebandVersion = $basebandVersion;
  }
  
  public function getBasebandVersion()
  {
    return $this->basebandVersion;
  }
  
  public function setBootloaderVersion($bootloaderVersion)
  {
    $this->bootloaderVersion = $bootloaderVersion;
  }
  
  public function getBootloaderVersion()
  {
    return $this->bootloaderVersion;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setBuildNumber($buildNumber)
  {
    $this->buildNumber = $buildNumber;
  }
  
  public function getBuildNumber()
  {
    return $this->buildNumber;
  }
  
  public function setCompromisedState($compromisedState)
  {
    $this->compromisedState = $compromisedState;
  }
  
  public function getCompromisedState()
  {
    return $this->compromisedState;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setEnabledDeveloperOptions($enabledDeveloperOptions)
  {
    $this->enabledDeveloperOptions = $enabledDeveloperOptions;
  }
  
  public function getEnabledDeveloperOptions()
  {
    return $this->enabledDeveloperOptions;
  }
  
  public function setEnabledUsbDebugging($enabledUsbDebugging)
  {
    $this->enabledUsbDebugging = $enabledUsbDebugging;
  }
  
  public function getEnabledUsbDebugging()
  {
    return $this->enabledUsbDebugging;
  }
  
  public function setEncryptionState($encryptionState)
  {
    $this->encryptionState = $encryptionState;
  }
  
  public function getEncryptionState()
  {
    return $this->encryptionState;
  }
  
  public function setEndpointVerificationSpecificAttributes(GoogleAppsCloudidentityDevicesV1EndpointVerificationSpecificAttributes $endpointVerificationSpecificAttributes)
  {
    $this->endpointVerificationSpecificAttributes = $endpointVerificationSpecificAttributes;
  }
  
  public function getEndpointVerificationSpecificAttributes()
  {
    return $this->endpointVerificationSpecificAttributes;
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
  
  public function setKernelVersion($kernelVersion)
  {
    $this->kernelVersion = $kernelVersion;
  }
  
  public function getKernelVersion()
  {
    return $this->kernelVersion;
  }
  
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
  
  public function setManagementState($managementState)
  {
    $this->managementState = $managementState;
  }
  
  public function getManagementState()
  {
    return $this->managementState;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkOperator($networkOperator)
  {
    $this->networkOperator = $networkOperator;
  }
  
  public function getNetworkOperator()
  {
    return $this->networkOperator;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setOtherAccounts($otherAccounts)
  {
    $this->otherAccounts = $otherAccounts;
  }
  
  public function getOtherAccounts()
  {
    return $this->otherAccounts;
  }
  
  public function setOwnerType($ownerType)
  {
    $this->ownerType = $ownerType;
  }
  
  public function getOwnerType()
  {
    return $this->ownerType;
  }
  
  public function setReleaseVersion($releaseVersion)
  {
    $this->releaseVersion = $releaseVersion;
  }
  
  public function getReleaseVersion()
  {
    return $this->releaseVersion;
  }
  
  public function setSecurityPatchTime($securityPatchTime)
  {
    $this->securityPatchTime = $securityPatchTime;
  }
  
  public function getSecurityPatchTime()
  {
    return $this->securityPatchTime;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setUnifiedDeviceId($unifiedDeviceId)
  {
    $this->unifiedDeviceId = $unifiedDeviceId;
  }
  
  public function getUnifiedDeviceId()
  {
    return $this->unifiedDeviceId;
  }
  
  public function setWifiMacAddresses($wifiMacAddresses)
  {
    $this->wifiMacAddresses = $wifiMacAddresses;
  }
  
  public function getWifiMacAddresses()
  {
    return $this->wifiMacAddresses;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1Device::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1Device');
