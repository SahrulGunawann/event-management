<?php


namespace Google\Service\Dfareporting;

class Placement extends \Google\Collection
{
  public const ACTIVE_STATUS_PLACEMENT_STATUS_UNKNOWN = 'PLACEMENT_STATUS_UNKNOWN';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_ACTIVE = 'PLACEMENT_STATUS_ACTIVE';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_INACTIVE = 'PLACEMENT_STATUS_INACTIVE';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_ARCHIVED = 'PLACEMENT_STATUS_ARCHIVED';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_PERMANENTLY_ARCHIVED = 'PLACEMENT_STATUS_PERMANENTLY_ARCHIVED';
  public const COMPATIBILITY_DISPLAY = 'DISPLAY';
  public const COMPATIBILITY_DISPLAY_INTERSTITIAL = 'DISPLAY_INTERSTITIAL';
  
  public const COMPATIBILITY_APP = 'APP';
  
  public const COMPATIBILITY_APP_INTERSTITIAL = 'APP_INTERSTITIAL';
  public const COMPATIBILITY_IN_STREAM_VIDEO = 'IN_STREAM_VIDEO';
  public const COMPATIBILITY_IN_STREAM_AUDIO = 'IN_STREAM_AUDIO';
  public const PAYMENT_SOURCE_PLACEMENT_AGENCY_PAID = 'PLACEMENT_AGENCY_PAID';
  public const PAYMENT_SOURCE_PLACEMENT_PUBLISHER_PAID = 'PLACEMENT_PUBLISHER_PAID';
  
  public const STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const STATUS_PAYMENT_ACCEPTED = 'PAYMENT_ACCEPTED';
  
  public const STATUS_PAYMENT_REJECTED = 'PAYMENT_REJECTED';
  
  public const STATUS_ACKNOWLEDGE_REJECTION = 'ACKNOWLEDGE_REJECTION';
  
  public const STATUS_ACKNOWLEDGE_ACCEPTANCE = 'ACKNOWLEDGE_ACCEPTANCE';
  
  public const STATUS_DRAFT = 'DRAFT';
  
  public const VPAID_ADAPTER_CHOICE_DEFAULT = 'DEFAULT';
  public const VPAID_ADAPTER_CHOICE_FLASH = 'FLASH';
  public const VPAID_ADAPTER_CHOICE_HTML5 = 'HTML5';
  public const VPAID_ADAPTER_CHOICE_BOTH = 'BOTH';
  protected $collection_key = 'tagFormats';
  
  public $accountId;
  
  public $activeStatus;
  
  public $adBlockingOptOut;
  
  public $adServingPlatformId;
  protected $additionalSizesType = Size::class;
  protected $additionalSizesDataType = 'array';
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $allowOnYoutube;
  
  public $campaignId;
  protected $campaignIdDimensionValueType = DimensionValue::class;
  protected $campaignIdDimensionValueDataType = '';
  
  public $comment;
  
  public $compatibility;
  
  public $contentCategoryId;
  protected $conversionDomainOverrideType = PlacementConversionDomainOverride::class;
  protected $conversionDomainOverrideDataType = '';
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $directorySiteId;
  protected $directorySiteIdDimensionValueType = DimensionValue::class;
  protected $directorySiteIdDimensionValueDataType = '';
  
  public $externalId;
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $keyName;
  
  public $kind;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  protected $lookbackConfigurationType = LookbackConfiguration::class;
  protected $lookbackConfigurationDataType = '';
  
  public $name;
  protected $partnerWrappingDataType = MeasurementPartnerWrappingData::class;
  protected $partnerWrappingDataDataType = '';
  
  public $paymentApproved;
  
  public $paymentSource;
  
  public $placementGroupId;
  protected $placementGroupIdDimensionValueType = DimensionValue::class;
  protected $placementGroupIdDimensionValueDataType = '';
  
  public $placementStrategyId;
  protected $pricingScheduleType = PricingSchedule::class;
  protected $pricingScheduleDataType = '';
  
  public $primary;
  protected $publisherUpdateInfoType = LastModifiedInfo::class;
  protected $publisherUpdateInfoDataType = '';
  
  public $siteId;
  protected $siteIdDimensionValueType = DimensionValue::class;
  protected $siteIdDimensionValueDataType = '';
  
  public $siteServed;
  protected $sizeType = Size::class;
  protected $sizeDataType = '';
  
  public $sslRequired;
  
  public $status;
  
  public $subaccountId;
  
  public $tagFormats;
  protected $tagSettingType = TagSetting::class;
  protected $tagSettingDataType = '';
  
  public $videoActiveViewOptOut;
  protected $videoSettingsType = VideoSettings::class;
  protected $videoSettingsDataType = '';
  
  public $vpaidAdapterChoice;
  
  public $wrappingOptOut;
  protected $youtubeSettingsType = YoutubeSettings::class;
  protected $youtubeSettingsDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setActiveStatus($activeStatus)
  {
    $this->activeStatus = $activeStatus;
  }
  
  public function getActiveStatus()
  {
    return $this->activeStatus;
  }
  
  public function setAdBlockingOptOut($adBlockingOptOut)
  {
    $this->adBlockingOptOut = $adBlockingOptOut;
  }
  
  public function getAdBlockingOptOut()
  {
    return $this->adBlockingOptOut;
  }
  
  public function setAdServingPlatformId($adServingPlatformId)
  {
    $this->adServingPlatformId = $adServingPlatformId;
  }
  
  public function getAdServingPlatformId()
  {
    return $this->adServingPlatformId;
  }
  
  public function setAdditionalSizes($additionalSizes)
  {
    $this->additionalSizes = $additionalSizes;
  }
  
  public function getAdditionalSizes()
  {
    return $this->additionalSizes;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setAllowOnYoutube($allowOnYoutube)
  {
    $this->allowOnYoutube = $allowOnYoutube;
  }
  
  public function getAllowOnYoutube()
  {
    return $this->allowOnYoutube;
  }
  
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  
  public function setCampaignIdDimensionValue(DimensionValue $campaignIdDimensionValue)
  {
    $this->campaignIdDimensionValue = $campaignIdDimensionValue;
  }
  
  public function getCampaignIdDimensionValue()
  {
    return $this->campaignIdDimensionValue;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setCompatibility($compatibility)
  {
    $this->compatibility = $compatibility;
  }
  
  public function getCompatibility()
  {
    return $this->compatibility;
  }
  
  public function setContentCategoryId($contentCategoryId)
  {
    $this->contentCategoryId = $contentCategoryId;
  }
  
  public function getContentCategoryId()
  {
    return $this->contentCategoryId;
  }
  
  public function setConversionDomainOverride(PlacementConversionDomainOverride $conversionDomainOverride)
  {
    $this->conversionDomainOverride = $conversionDomainOverride;
  }
  
  public function getConversionDomainOverride()
  {
    return $this->conversionDomainOverride;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setDirectorySiteId($directorySiteId)
  {
    $this->directorySiteId = $directorySiteId;
  }
  
  public function getDirectorySiteId()
  {
    return $this->directorySiteId;
  }
  
  public function setDirectorySiteIdDimensionValue(DimensionValue $directorySiteIdDimensionValue)
  {
    $this->directorySiteIdDimensionValue = $directorySiteIdDimensionValue;
  }
  
  public function getDirectorySiteIdDimensionValue()
  {
    return $this->directorySiteIdDimensionValue;
  }
  
  public function setExternalId($externalId)
  {
    $this->externalId = $externalId;
  }
  
  public function getExternalId()
  {
    return $this->externalId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdDimensionValue(DimensionValue $idDimensionValue)
  {
    $this->idDimensionValue = $idDimensionValue;
  }
  
  public function getIdDimensionValue()
  {
    return $this->idDimensionValue;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
  }
  
  public function setLookbackConfiguration(LookbackConfiguration $lookbackConfiguration)
  {
    $this->lookbackConfiguration = $lookbackConfiguration;
  }
  
  public function getLookbackConfiguration()
  {
    return $this->lookbackConfiguration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartnerWrappingData(MeasurementPartnerWrappingData $partnerWrappingData)
  {
    $this->partnerWrappingData = $partnerWrappingData;
  }
  
  public function getPartnerWrappingData()
  {
    return $this->partnerWrappingData;
  }
  
  public function setPaymentApproved($paymentApproved)
  {
    $this->paymentApproved = $paymentApproved;
  }
  
  public function getPaymentApproved()
  {
    return $this->paymentApproved;
  }
  
  public function setPaymentSource($paymentSource)
  {
    $this->paymentSource = $paymentSource;
  }
  
  public function getPaymentSource()
  {
    return $this->paymentSource;
  }
  
  public function setPlacementGroupId($placementGroupId)
  {
    $this->placementGroupId = $placementGroupId;
  }
  
  public function getPlacementGroupId()
  {
    return $this->placementGroupId;
  }
  
  public function setPlacementGroupIdDimensionValue(DimensionValue $placementGroupIdDimensionValue)
  {
    $this->placementGroupIdDimensionValue = $placementGroupIdDimensionValue;
  }
  
  public function getPlacementGroupIdDimensionValue()
  {
    return $this->placementGroupIdDimensionValue;
  }
  
  public function setPlacementStrategyId($placementStrategyId)
  {
    $this->placementStrategyId = $placementStrategyId;
  }
  
  public function getPlacementStrategyId()
  {
    return $this->placementStrategyId;
  }
  
  public function setPricingSchedule(PricingSchedule $pricingSchedule)
  {
    $this->pricingSchedule = $pricingSchedule;
  }
  
  public function getPricingSchedule()
  {
    return $this->pricingSchedule;
  }
  
  public function setPrimary($primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setPublisherUpdateInfo(LastModifiedInfo $publisherUpdateInfo)
  {
    $this->publisherUpdateInfo = $publisherUpdateInfo;
  }
  
  public function getPublisherUpdateInfo()
  {
    return $this->publisherUpdateInfo;
  }
  
  public function setSiteId($siteId)
  {
    $this->siteId = $siteId;
  }
  
  public function getSiteId()
  {
    return $this->siteId;
  }
  
  public function setSiteIdDimensionValue(DimensionValue $siteIdDimensionValue)
  {
    $this->siteIdDimensionValue = $siteIdDimensionValue;
  }
  
  public function getSiteIdDimensionValue()
  {
    return $this->siteIdDimensionValue;
  }
  
  public function setSiteServed($siteServed)
  {
    $this->siteServed = $siteServed;
  }
  
  public function getSiteServed()
  {
    return $this->siteServed;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSslRequired($sslRequired)
  {
    $this->sslRequired = $sslRequired;
  }
  
  public function getSslRequired()
  {
    return $this->sslRequired;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setTagFormats($tagFormats)
  {
    $this->tagFormats = $tagFormats;
  }
  
  public function getTagFormats()
  {
    return $this->tagFormats;
  }
  
  public function setTagSetting(TagSetting $tagSetting)
  {
    $this->tagSetting = $tagSetting;
  }
  
  public function getTagSetting()
  {
    return $this->tagSetting;
  }
  
  public function setVideoActiveViewOptOut($videoActiveViewOptOut)
  {
    $this->videoActiveViewOptOut = $videoActiveViewOptOut;
  }
  
  public function getVideoActiveViewOptOut()
  {
    return $this->videoActiveViewOptOut;
  }
  
  public function setVideoSettings(VideoSettings $videoSettings)
  {
    $this->videoSettings = $videoSettings;
  }
  
  public function getVideoSettings()
  {
    return $this->videoSettings;
  }
  
  public function setVpaidAdapterChoice($vpaidAdapterChoice)
  {
    $this->vpaidAdapterChoice = $vpaidAdapterChoice;
  }
  
  public function getVpaidAdapterChoice()
  {
    return $this->vpaidAdapterChoice;
  }
  
  public function setWrappingOptOut($wrappingOptOut)
  {
    $this->wrappingOptOut = $wrappingOptOut;
  }
  
  public function getWrappingOptOut()
  {
    return $this->wrappingOptOut;
  }
  
  public function setYoutubeSettings(YoutubeSettings $youtubeSettings)
  {
    $this->youtubeSettings = $youtubeSettings;
  }
  
  public function getYoutubeSettings()
  {
    return $this->youtubeSettings;
  }
}


class_alias(Placement::class, 'Google_Service_Dfareporting_Placement');
