<?php


namespace Google\Service\DisplayVideo;

class Advertiser extends \Google\Model
{
  
  public const CONTAINS_EU_POLITICAL_ADS_EU_POLITICAL_ADVERTISING_STATUS_UNKNOWN = 'EU_POLITICAL_ADVERTISING_STATUS_UNKNOWN';
  
  public const CONTAINS_EU_POLITICAL_ADS_CONTAINS_EU_POLITICAL_ADVERTISING = 'CONTAINS_EU_POLITICAL_ADVERTISING';
  
  public const CONTAINS_EU_POLITICAL_ADS_DOES_NOT_CONTAIN_EU_POLITICAL_ADVERTISING = 'DOES_NOT_CONTAIN_EU_POLITICAL_ADVERTISING';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  protected $adServerConfigType = AdvertiserAdServerConfig::class;
  protected $adServerConfigDataType = '';
  
  public $advertiserId;
  protected $billingConfigType = AdvertiserBillingConfig::class;
  protected $billingConfigDataType = '';
  
  public $containsEuPoliticalAds;
  protected $creativeConfigType = AdvertiserCreativeConfig::class;
  protected $creativeConfigDataType = '';
  protected $dataAccessConfigType = AdvertiserDataAccessConfig::class;
  protected $dataAccessConfigDataType = '';
  
  public $displayName;
  
  public $entityStatus;
  protected $generalConfigType = AdvertiserGeneralConfig::class;
  protected $generalConfigDataType = '';
  protected $integrationDetailsType = IntegrationDetails::class;
  protected $integrationDetailsDataType = '';
  
  public $name;
  
  public $partnerId;
  
  public $prismaEnabled;
  protected $servingConfigType = AdvertiserTargetingConfig::class;
  protected $servingConfigDataType = '';
  
  public $updateTime;

  
  public function setAdServerConfig(AdvertiserAdServerConfig $adServerConfig)
  {
    $this->adServerConfig = $adServerConfig;
  }
  
  public function getAdServerConfig()
  {
    return $this->adServerConfig;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setBillingConfig(AdvertiserBillingConfig $billingConfig)
  {
    $this->billingConfig = $billingConfig;
  }
  
  public function getBillingConfig()
  {
    return $this->billingConfig;
  }
  
  public function setContainsEuPoliticalAds($containsEuPoliticalAds)
  {
    $this->containsEuPoliticalAds = $containsEuPoliticalAds;
  }
  
  public function getContainsEuPoliticalAds()
  {
    return $this->containsEuPoliticalAds;
  }
  
  public function setCreativeConfig(AdvertiserCreativeConfig $creativeConfig)
  {
    $this->creativeConfig = $creativeConfig;
  }
  
  public function getCreativeConfig()
  {
    return $this->creativeConfig;
  }
  
  public function setDataAccessConfig(AdvertiserDataAccessConfig $dataAccessConfig)
  {
    $this->dataAccessConfig = $dataAccessConfig;
  }
  
  public function getDataAccessConfig()
  {
    return $this->dataAccessConfig;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setGeneralConfig(AdvertiserGeneralConfig $generalConfig)
  {
    $this->generalConfig = $generalConfig;
  }
  
  public function getGeneralConfig()
  {
    return $this->generalConfig;
  }
  
  public function setIntegrationDetails(IntegrationDetails $integrationDetails)
  {
    $this->integrationDetails = $integrationDetails;
  }
  
  public function getIntegrationDetails()
  {
    return $this->integrationDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
  
  public function setPrismaEnabled($prismaEnabled)
  {
    $this->prismaEnabled = $prismaEnabled;
  }
  
  public function getPrismaEnabled()
  {
    return $this->prismaEnabled;
  }
  
  public function setServingConfig(AdvertiserTargetingConfig $servingConfig)
  {
    $this->servingConfig = $servingConfig;
  }
  
  public function getServingConfig()
  {
    return $this->servingConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Advertiser::class, 'Google_Service_DisplayVideo_Advertiser');
