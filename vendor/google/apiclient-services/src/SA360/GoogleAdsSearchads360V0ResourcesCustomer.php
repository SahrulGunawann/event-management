<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCustomer extends \Google\Model
{
  
  public const ACCOUNT_LEVEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ACCOUNT_LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const ACCOUNT_LEVEL_CLIENT_ACCOUNT_FACEBOOK = 'CLIENT_ACCOUNT_FACEBOOK';
  
  public const ACCOUNT_LEVEL_CLIENT_ACCOUNT_GOOGLE_ADS = 'CLIENT_ACCOUNT_GOOGLE_ADS';
  
  public const ACCOUNT_LEVEL_CLIENT_ACCOUNT_MICROSOFT = 'CLIENT_ACCOUNT_MICROSOFT';
  
  public const ACCOUNT_LEVEL_CLIENT_ACCOUNT_YAHOO_JAPAN = 'CLIENT_ACCOUNT_YAHOO_JAPAN';
  
  public const ACCOUNT_LEVEL_CLIENT_ACCOUNT_ENGINE_TRACK = 'CLIENT_ACCOUNT_ENGINE_TRACK';
  
  public const ACCOUNT_LEVEL_MANAGER = 'MANAGER';
  
  public const ACCOUNT_LEVEL_SUB_MANAGER = 'SUB_MANAGER';
  
  public const ACCOUNT_LEVEL_ASSOCIATE_MANAGER = 'ASSOCIATE_MANAGER';
  
  public const ACCOUNT_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ACCOUNT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const ACCOUNT_STATUS_ENABLED = 'ENABLED';
  
  public const ACCOUNT_STATUS_PAUSED = 'PAUSED';
  
  public const ACCOUNT_STATUS_SUSPENDED = 'SUSPENDED';
  
  public const ACCOUNT_STATUS_REMOVED = 'REMOVED';
  
  public const ACCOUNT_STATUS_DRAFT = 'DRAFT';
  
  public const ACCOUNT_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ACCOUNT_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ACCOUNT_TYPE_BAIDU = 'BAIDU';
  
  public const ACCOUNT_TYPE_ENGINE_TRACK = 'ENGINE_TRACK';
  
  public const ACCOUNT_TYPE_FACEBOOK = 'FACEBOOK';
  
  public const ACCOUNT_TYPE_FACEBOOK_GATEWAY = 'FACEBOOK_GATEWAY';
  
  public const ACCOUNT_TYPE_GOOGLE_ADS = 'GOOGLE_ADS';
  
  public const ACCOUNT_TYPE_MICROSOFT = 'MICROSOFT';
  
  public const ACCOUNT_TYPE_SEARCH_ADS_360 = 'SEARCH_ADS_360';
  
  public const ACCOUNT_TYPE_YAHOO_JAPAN = 'YAHOO_JAPAN';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_CANCELED = 'CANCELED';
  
  public const STATUS_SUSPENDED = 'SUSPENDED';
  
  public const STATUS_CLOSED = 'CLOSED';
  
  public $accountLevel;
  
  public $accountStatus;
  
  public $accountType;
  
  public $associateManagerDescriptiveName;
  
  public $associateManagerId;
  
  public $autoTaggingEnabled;
  protected $conversionTrackingSettingType = GoogleAdsSearchads360V0ResourcesConversionTrackingSetting::class;
  protected $conversionTrackingSettingDataType = '';
  
  public $creationTime;
  
  public $currencyCode;
  
  public $descriptiveName;
  protected $doubleClickCampaignManagerSettingType = GoogleAdsSearchads360V0ResourcesDoubleClickCampaignManagerSetting::class;
  protected $doubleClickCampaignManagerSettingDataType = '';
  
  public $engineId;
  
  public $finalUrlSuffix;
  
  public $id;
  
  public $lastModifiedTime;
  
  public $manager;
  
  public $managerDescriptiveName;
  
  public $managerId;
  
  public $resourceName;
  
  public $status;
  
  public $subManagerDescriptiveName;
  
  public $subManagerId;
  
  public $timeZone;
  
  public $trackingUrlTemplate;

  
  public function setAccountLevel($accountLevel)
  {
    $this->accountLevel = $accountLevel;
  }
  
  public function getAccountLevel()
  {
    return $this->accountLevel;
  }
  
  public function setAccountStatus($accountStatus)
  {
    $this->accountStatus = $accountStatus;
  }
  
  public function getAccountStatus()
  {
    return $this->accountStatus;
  }
  
  public function setAccountType($accountType)
  {
    $this->accountType = $accountType;
  }
  
  public function getAccountType()
  {
    return $this->accountType;
  }
  
  public function setAssociateManagerDescriptiveName($associateManagerDescriptiveName)
  {
    $this->associateManagerDescriptiveName = $associateManagerDescriptiveName;
  }
  
  public function getAssociateManagerDescriptiveName()
  {
    return $this->associateManagerDescriptiveName;
  }
  
  public function setAssociateManagerId($associateManagerId)
  {
    $this->associateManagerId = $associateManagerId;
  }
  
  public function getAssociateManagerId()
  {
    return $this->associateManagerId;
  }
  
  public function setAutoTaggingEnabled($autoTaggingEnabled)
  {
    $this->autoTaggingEnabled = $autoTaggingEnabled;
  }
  
  public function getAutoTaggingEnabled()
  {
    return $this->autoTaggingEnabled;
  }
  
  public function setConversionTrackingSetting(GoogleAdsSearchads360V0ResourcesConversionTrackingSetting $conversionTrackingSetting)
  {
    $this->conversionTrackingSetting = $conversionTrackingSetting;
  }
  
  public function getConversionTrackingSetting()
  {
    return $this->conversionTrackingSetting;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDescriptiveName($descriptiveName)
  {
    $this->descriptiveName = $descriptiveName;
  }
  
  public function getDescriptiveName()
  {
    return $this->descriptiveName;
  }
  
  public function setDoubleClickCampaignManagerSetting(GoogleAdsSearchads360V0ResourcesDoubleClickCampaignManagerSetting $doubleClickCampaignManagerSetting)
  {
    $this->doubleClickCampaignManagerSetting = $doubleClickCampaignManagerSetting;
  }
  
  public function getDoubleClickCampaignManagerSetting()
  {
    return $this->doubleClickCampaignManagerSetting;
  }
  
  public function setEngineId($engineId)
  {
    $this->engineId = $engineId;
  }
  
  public function getEngineId()
  {
    return $this->engineId;
  }
  
  public function setFinalUrlSuffix($finalUrlSuffix)
  {
    $this->finalUrlSuffix = $finalUrlSuffix;
  }
  
  public function getFinalUrlSuffix()
  {
    return $this->finalUrlSuffix;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setManager($manager)
  {
    $this->manager = $manager;
  }
  
  public function getManager()
  {
    return $this->manager;
  }
  
  public function setManagerDescriptiveName($managerDescriptiveName)
  {
    $this->managerDescriptiveName = $managerDescriptiveName;
  }
  
  public function getManagerDescriptiveName()
  {
    return $this->managerDescriptiveName;
  }
  
  public function setManagerId($managerId)
  {
    $this->managerId = $managerId;
  }
  
  public function getManagerId()
  {
    return $this->managerId;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubManagerDescriptiveName($subManagerDescriptiveName)
  {
    $this->subManagerDescriptiveName = $subManagerDescriptiveName;
  }
  
  public function getSubManagerDescriptiveName()
  {
    return $this->subManagerDescriptiveName;
  }
  
  public function setSubManagerId($subManagerId)
  {
    $this->subManagerId = $subManagerId;
  }
  
  public function getSubManagerId()
  {
    return $this->subManagerId;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTrackingUrlTemplate($trackingUrlTemplate)
  {
    $this->trackingUrlTemplate = $trackingUrlTemplate;
  }
  
  public function getTrackingUrlTemplate()
  {
    return $this->trackingUrlTemplate;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCustomer::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCustomer');
