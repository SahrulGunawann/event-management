<?php


namespace Google\Service\DisplayVideo;

class InventorySource extends \Google\Collection
{
  
  public const COMMITMENT_INVENTORY_SOURCE_COMMITMENT_UNSPECIFIED = 'INVENTORY_SOURCE_COMMITMENT_UNSPECIFIED';
  
  public const COMMITMENT_INVENTORY_SOURCE_COMMITMENT_GUARANTEED = 'INVENTORY_SOURCE_COMMITMENT_GUARANTEED';
  
  public const COMMITMENT_INVENTORY_SOURCE_COMMITMENT_NON_GUARANTEED = 'INVENTORY_SOURCE_COMMITMENT_NON_GUARANTEED';
  
  public const DELIVERY_METHOD_INVENTORY_SOURCE_DELIVERY_METHOD_UNSPECIFIED = 'INVENTORY_SOURCE_DELIVERY_METHOD_UNSPECIFIED';
  
  public const DELIVERY_METHOD_INVENTORY_SOURCE_DELIVERY_METHOD_PROGRAMMATIC = 'INVENTORY_SOURCE_DELIVERY_METHOD_PROGRAMMATIC';
  
  public const DELIVERY_METHOD_INVENTORY_SOURCE_DELIVERY_METHOD_TAG = 'INVENTORY_SOURCE_DELIVERY_METHOD_TAG';
  
  public const EXCHANGE_EXCHANGE_UNSPECIFIED = 'EXCHANGE_UNSPECIFIED';
  
  public const EXCHANGE_EXCHANGE_GOOGLE_AD_MANAGER = 'EXCHANGE_GOOGLE_AD_MANAGER';
  
  public const EXCHANGE_EXCHANGE_APPNEXUS = 'EXCHANGE_APPNEXUS';
  
  public const EXCHANGE_EXCHANGE_BRIGHTROLL = 'EXCHANGE_BRIGHTROLL';
  
  public const EXCHANGE_EXCHANGE_ADFORM = 'EXCHANGE_ADFORM';
  
  public const EXCHANGE_EXCHANGE_ADMETA = 'EXCHANGE_ADMETA';
  
  public const EXCHANGE_EXCHANGE_ADMIXER = 'EXCHANGE_ADMIXER';
  
  public const EXCHANGE_EXCHANGE_ADSMOGO = 'EXCHANGE_ADSMOGO';
  
  public const EXCHANGE_EXCHANGE_ADSWIZZ = 'EXCHANGE_ADSWIZZ';
  
  public const EXCHANGE_EXCHANGE_BIDSWITCH = 'EXCHANGE_BIDSWITCH';
  
  public const EXCHANGE_EXCHANGE_BRIGHTROLL_DISPLAY = 'EXCHANGE_BRIGHTROLL_DISPLAY';
  
  public const EXCHANGE_EXCHANGE_CADREON = 'EXCHANGE_CADREON';
  
  public const EXCHANGE_EXCHANGE_DAILYMOTION = 'EXCHANGE_DAILYMOTION';
  
  public const EXCHANGE_EXCHANGE_FIVE = 'EXCHANGE_FIVE';
  
  public const EXCHANGE_EXCHANGE_FLUCT = 'EXCHANGE_FLUCT';
  
  public const EXCHANGE_EXCHANGE_FREEWHEEL = 'EXCHANGE_FREEWHEEL';
  
  public const EXCHANGE_EXCHANGE_GENIEE = 'EXCHANGE_GENIEE';
  
  public const EXCHANGE_EXCHANGE_GUMGUM = 'EXCHANGE_GUMGUM';
  
  public const EXCHANGE_EXCHANGE_IMOBILE = 'EXCHANGE_IMOBILE';
  
  public const EXCHANGE_EXCHANGE_IBILLBOARD = 'EXCHANGE_IBILLBOARD';
  
  public const EXCHANGE_EXCHANGE_IMPROVE_DIGITAL = 'EXCHANGE_IMPROVE_DIGITAL';
  
  public const EXCHANGE_EXCHANGE_INDEX = 'EXCHANGE_INDEX';
  
  public const EXCHANGE_EXCHANGE_KARGO = 'EXCHANGE_KARGO';
  
  public const EXCHANGE_EXCHANGE_MICROAD = 'EXCHANGE_MICROAD';
  
  public const EXCHANGE_EXCHANGE_MOPUB = 'EXCHANGE_MOPUB';
  
  public const EXCHANGE_EXCHANGE_NEND = 'EXCHANGE_NEND';
  
  public const EXCHANGE_EXCHANGE_ONE_BY_AOL_DISPLAY = 'EXCHANGE_ONE_BY_AOL_DISPLAY';
  
  public const EXCHANGE_EXCHANGE_ONE_BY_AOL_MOBILE = 'EXCHANGE_ONE_BY_AOL_MOBILE';
  
  public const EXCHANGE_EXCHANGE_ONE_BY_AOL_VIDEO = 'EXCHANGE_ONE_BY_AOL_VIDEO';
  
  public const EXCHANGE_EXCHANGE_OOYALA = 'EXCHANGE_OOYALA';
  
  public const EXCHANGE_EXCHANGE_OPENX = 'EXCHANGE_OPENX';
  
  public const EXCHANGE_EXCHANGE_PERMODO = 'EXCHANGE_PERMODO';
  
  public const EXCHANGE_EXCHANGE_PLATFORMONE = 'EXCHANGE_PLATFORMONE';
  
  public const EXCHANGE_EXCHANGE_PLATFORMID = 'EXCHANGE_PLATFORMID';
  
  public const EXCHANGE_EXCHANGE_PUBMATIC = 'EXCHANGE_PUBMATIC';
  
  public const EXCHANGE_EXCHANGE_PULSEPOINT = 'EXCHANGE_PULSEPOINT';
  
  public const EXCHANGE_EXCHANGE_REVENUEMAX = 'EXCHANGE_REVENUEMAX';
  
  public const EXCHANGE_EXCHANGE_RUBICON = 'EXCHANGE_RUBICON';
  
  public const EXCHANGE_EXCHANGE_SMARTCLIP = 'EXCHANGE_SMARTCLIP';
  
  public const EXCHANGE_EXCHANGE_SMARTRTB = 'EXCHANGE_SMARTRTB';
  
  public const EXCHANGE_EXCHANGE_SMARTSTREAMTV = 'EXCHANGE_SMARTSTREAMTV';
  
  public const EXCHANGE_EXCHANGE_SOVRN = 'EXCHANGE_SOVRN';
  
  public const EXCHANGE_EXCHANGE_SPOTXCHANGE = 'EXCHANGE_SPOTXCHANGE';
  
  public const EXCHANGE_EXCHANGE_STROER = 'EXCHANGE_STROER';
  
  public const EXCHANGE_EXCHANGE_TEADSTV = 'EXCHANGE_TEADSTV';
  
  public const EXCHANGE_EXCHANGE_TELARIA = 'EXCHANGE_TELARIA';
  
  public const EXCHANGE_EXCHANGE_TVN = 'EXCHANGE_TVN';
  
  public const EXCHANGE_EXCHANGE_UNITED = 'EXCHANGE_UNITED';
  
  public const EXCHANGE_EXCHANGE_YIELDLAB = 'EXCHANGE_YIELDLAB';
  
  public const EXCHANGE_EXCHANGE_YIELDMO = 'EXCHANGE_YIELDMO';
  
  public const EXCHANGE_EXCHANGE_UNRULYX = 'EXCHANGE_UNRULYX';
  
  public const EXCHANGE_EXCHANGE_OPEN8 = 'EXCHANGE_OPEN8';
  
  public const EXCHANGE_EXCHANGE_TRITON = 'EXCHANGE_TRITON';
  
  public const EXCHANGE_EXCHANGE_TRIPLELIFT = 'EXCHANGE_TRIPLELIFT';
  
  public const EXCHANGE_EXCHANGE_TABOOLA = 'EXCHANGE_TABOOLA';
  
  public const EXCHANGE_EXCHANGE_INMOBI = 'EXCHANGE_INMOBI';
  
  public const EXCHANGE_EXCHANGE_SMAATO = 'EXCHANGE_SMAATO';
  
  public const EXCHANGE_EXCHANGE_AJA = 'EXCHANGE_AJA';
  
  public const EXCHANGE_EXCHANGE_SUPERSHIP = 'EXCHANGE_SUPERSHIP';
  
  public const EXCHANGE_EXCHANGE_NEXSTAR_DIGITAL = 'EXCHANGE_NEXSTAR_DIGITAL';
  
  public const EXCHANGE_EXCHANGE_WAZE = 'EXCHANGE_WAZE';
  
  public const EXCHANGE_EXCHANGE_SOUNDCAST = 'EXCHANGE_SOUNDCAST';
  
  public const EXCHANGE_EXCHANGE_SHARETHROUGH = 'EXCHANGE_SHARETHROUGH';
  
  public const EXCHANGE_EXCHANGE_FYBER = 'EXCHANGE_FYBER';
  
  public const EXCHANGE_EXCHANGE_RED_FOR_PUBLISHERS = 'EXCHANGE_RED_FOR_PUBLISHERS';
  
  public const EXCHANGE_EXCHANGE_MEDIANET = 'EXCHANGE_MEDIANET';
  
  public const EXCHANGE_EXCHANGE_TAPJOY = 'EXCHANGE_TAPJOY';
  
  public const EXCHANGE_EXCHANGE_VISTAR = 'EXCHANGE_VISTAR';
  
  public const EXCHANGE_EXCHANGE_DAX = 'EXCHANGE_DAX';
  
  public const EXCHANGE_EXCHANGE_JCD = 'EXCHANGE_JCD';
  
  public const EXCHANGE_EXCHANGE_PLACE_EXCHANGE = 'EXCHANGE_PLACE_EXCHANGE';
  
  public const EXCHANGE_EXCHANGE_APPLOVIN = 'EXCHANGE_APPLOVIN';
  
  public const EXCHANGE_EXCHANGE_CONNATIX = 'EXCHANGE_CONNATIX';
  
  public const EXCHANGE_EXCHANGE_RESET_DIGITAL = 'EXCHANGE_RESET_DIGITAL';
  
  public const EXCHANGE_EXCHANGE_HIVESTACK = 'EXCHANGE_HIVESTACK';
  
  public const EXCHANGE_EXCHANGE_DRAX = 'EXCHANGE_DRAX';
  
  public const EXCHANGE_EXCHANGE_APPLOVIN_GBID = 'EXCHANGE_APPLOVIN_GBID';
  
  public const EXCHANGE_EXCHANGE_FYBER_GBID = 'EXCHANGE_FYBER_GBID';
  
  public const EXCHANGE_EXCHANGE_UNITY_GBID = 'EXCHANGE_UNITY_GBID';
  
  public const EXCHANGE_EXCHANGE_CHARTBOOST_GBID = 'EXCHANGE_CHARTBOOST_GBID';
  
  public const EXCHANGE_EXCHANGE_ADMOST_GBID = 'EXCHANGE_ADMOST_GBID';
  
  public const EXCHANGE_EXCHANGE_TOPON_GBID = 'EXCHANGE_TOPON_GBID';
  
  public const EXCHANGE_EXCHANGE_NETFLIX = 'EXCHANGE_NETFLIX';
  
  public const EXCHANGE_EXCHANGE_CORE = 'EXCHANGE_CORE';
  
  public const EXCHANGE_EXCHANGE_COMMERCE_GRID = 'EXCHANGE_COMMERCE_GRID';
  
  public const EXCHANGE_EXCHANGE_SPOTIFY = 'EXCHANGE_SPOTIFY';
  
  public const EXCHANGE_EXCHANGE_TUBI = 'EXCHANGE_TUBI';
  
  public const EXCHANGE_EXCHANGE_SNAP = 'EXCHANGE_SNAP';
  
  public const EXCHANGE_EXCHANGE_CADENT = 'EXCHANGE_CADENT';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_INVENTORY_SOURCE_PRODUCT_TYPE_UNSPECIFIED = 'INVENTORY_SOURCE_PRODUCT_TYPE_UNSPECIFIED';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_PREFERRED_DEAL = 'PREFERRED_DEAL';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_PRIVATE_AUCTION = 'PRIVATE_AUCTION';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_PROGRAMMATIC_GUARANTEED = 'PROGRAMMATIC_GUARANTEED';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_TAG_GUARANTEED = 'TAG_GUARANTEED';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_YOUTUBE_RESERVE = 'YOUTUBE_RESERVE';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_INSTANT_RESERVE = 'INSTANT_RESERVE';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_GUARANTEED_PACKAGE = 'GUARANTEED_PACKAGE';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_PROGRAMMATIC_TV = 'PROGRAMMATIC_TV';
  
  public const INVENTORY_SOURCE_PRODUCT_TYPE_AUCTION_PACKAGE = 'AUCTION_PACKAGE';
  
  public const INVENTORY_SOURCE_TYPE_INVENTORY_SOURCE_TYPE_UNSPECIFIED = 'INVENTORY_SOURCE_TYPE_UNSPECIFIED';
  
  public const INVENTORY_SOURCE_TYPE_INVENTORY_SOURCE_TYPE_PRIVATE = 'INVENTORY_SOURCE_TYPE_PRIVATE';
  
  public const INVENTORY_SOURCE_TYPE_INVENTORY_SOURCE_TYPE_AUCTION_PACKAGE = 'INVENTORY_SOURCE_TYPE_AUCTION_PACKAGE';
  protected $collection_key = 'readPartnerIds';
  
  public $commitment;
  protected $creativeConfigsType = CreativeConfig::class;
  protected $creativeConfigsDataType = 'array';
  
  public $dealId;
  
  public $deliveryMethod;
  
  public $displayName;
  
  public $exchange;
  
  public $guaranteedOrderId;
  
  public $inventorySourceId;
  
  public $inventorySourceProductType;
  
  public $inventorySourceType;
  
  public $name;
  
  public $publisherName;
  protected $rateDetailsType = RateDetails::class;
  protected $rateDetailsDataType = '';
  
  public $readAdvertiserIds;
  
  public $readPartnerIds;
  protected $readWriteAccessorsType = InventorySourceAccessors::class;
  protected $readWriteAccessorsDataType = '';
  protected $statusType = InventorySourceStatus::class;
  protected $statusDataType = '';
  protected $timeRangeType = TimeRange::class;
  protected $timeRangeDataType = '';
  
  public $updateTime;

  
  public function setCommitment($commitment)
  {
    $this->commitment = $commitment;
  }
  
  public function getCommitment()
  {
    return $this->commitment;
  }
  
  public function setCreativeConfigs($creativeConfigs)
  {
    $this->creativeConfigs = $creativeConfigs;
  }
  
  public function getCreativeConfigs()
  {
    return $this->creativeConfigs;
  }
  
  public function setDealId($dealId)
  {
    $this->dealId = $dealId;
  }
  
  public function getDealId()
  {
    return $this->dealId;
  }
  
  public function setDeliveryMethod($deliveryMethod)
  {
    $this->deliveryMethod = $deliveryMethod;
  }
  
  public function getDeliveryMethod()
  {
    return $this->deliveryMethod;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExchange($exchange)
  {
    $this->exchange = $exchange;
  }
  
  public function getExchange()
  {
    return $this->exchange;
  }
  
  public function setGuaranteedOrderId($guaranteedOrderId)
  {
    $this->guaranteedOrderId = $guaranteedOrderId;
  }
  
  public function getGuaranteedOrderId()
  {
    return $this->guaranteedOrderId;
  }
  
  public function setInventorySourceId($inventorySourceId)
  {
    $this->inventorySourceId = $inventorySourceId;
  }
  
  public function getInventorySourceId()
  {
    return $this->inventorySourceId;
  }
  
  public function setInventorySourceProductType($inventorySourceProductType)
  {
    $this->inventorySourceProductType = $inventorySourceProductType;
  }
  
  public function getInventorySourceProductType()
  {
    return $this->inventorySourceProductType;
  }
  
  public function setInventorySourceType($inventorySourceType)
  {
    $this->inventorySourceType = $inventorySourceType;
  }
  
  public function getInventorySourceType()
  {
    return $this->inventorySourceType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublisherName($publisherName)
  {
    $this->publisherName = $publisherName;
  }
  
  public function getPublisherName()
  {
    return $this->publisherName;
  }
  
  public function setRateDetails(RateDetails $rateDetails)
  {
    $this->rateDetails = $rateDetails;
  }
  
  public function getRateDetails()
  {
    return $this->rateDetails;
  }
  
  public function setReadAdvertiserIds($readAdvertiserIds)
  {
    $this->readAdvertiserIds = $readAdvertiserIds;
  }
  
  public function getReadAdvertiserIds()
  {
    return $this->readAdvertiserIds;
  }
  
  public function setReadPartnerIds($readPartnerIds)
  {
    $this->readPartnerIds = $readPartnerIds;
  }
  
  public function getReadPartnerIds()
  {
    return $this->readPartnerIds;
  }
  
  public function setReadWriteAccessors(InventorySourceAccessors $readWriteAccessors)
  {
    $this->readWriteAccessors = $readWriteAccessors;
  }
  
  public function getReadWriteAccessors()
  {
    return $this->readWriteAccessors;
  }
  
  public function setStatus(InventorySourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTimeRange(TimeRange $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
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


class_alias(InventorySource::class, 'Google_Service_DisplayVideo_InventorySource');
