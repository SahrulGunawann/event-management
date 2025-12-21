<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaign extends \Google\Collection
{
  
  public const AD_SERVING_OPTIMIZATION_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_OPTIMIZE = 'OPTIMIZE';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_CONVERSION_OPTIMIZE = 'CONVERSION_OPTIMIZE';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_ROTATE = 'ROTATE';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_ROTATE_INDEFINITELY = 'ROTATE_INDEFINITELY';
  
  public const AD_SERVING_OPTIMIZATION_STATUS_UNAVAILABLE = 'UNAVAILABLE';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SEARCH_MOBILE_APP = 'SEARCH_MOBILE_APP';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_DISPLAY_MOBILE_APP = 'DISPLAY_MOBILE_APP';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SEARCH_EXPRESS = 'SEARCH_EXPRESS';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_DISPLAY_EXPRESS = 'DISPLAY_EXPRESS';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SHOPPING_SMART_ADS = 'SHOPPING_SMART_ADS';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_DISPLAY_GMAIL_AD = 'DISPLAY_GMAIL_AD';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_DISPLAY_SMART_CAMPAIGN = 'DISPLAY_SMART_CAMPAIGN';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_VIDEO_OUTSTREAM = 'VIDEO_OUTSTREAM';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_VIDEO_ACTION = 'VIDEO_ACTION';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_VIDEO_NON_SKIPPABLE = 'VIDEO_NON_SKIPPABLE';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_APP_CAMPAIGN = 'APP_CAMPAIGN';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_APP_CAMPAIGN_FOR_ENGAGEMENT = 'APP_CAMPAIGN_FOR_ENGAGEMENT';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_LOCAL_CAMPAIGN = 'LOCAL_CAMPAIGN';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SHOPPING_COMPARISON_LISTING_ADS = 'SHOPPING_COMPARISON_LISTING_ADS';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SMART_CAMPAIGN = 'SMART_CAMPAIGN';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_VIDEO_SEQUENCE = 'VIDEO_SEQUENCE';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_APP_CAMPAIGN_FOR_PRE_REGISTRATION = 'APP_CAMPAIGN_FOR_PRE_REGISTRATION';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_VIDEO_REACH_TARGET_FREQUENCY = 'VIDEO_REACH_TARGET_FREQUENCY';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_TRAVEL_ACTIVITIES = 'TRAVEL_ACTIVITIES';
  
  public const ADVERTISING_CHANNEL_SUB_TYPE_SOCIAL_FACEBOOK_TRACKING_ONLY = 'SOCIAL_FACEBOOK_TRACKING_ONLY';
  
  public const ADVERTISING_CHANNEL_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ADVERTISING_CHANNEL_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ADVERTISING_CHANNEL_TYPE_SEARCH = 'SEARCH';
  
  public const ADVERTISING_CHANNEL_TYPE_DISPLAY = 'DISPLAY';
  
  public const ADVERTISING_CHANNEL_TYPE_SHOPPING = 'SHOPPING';
  
  public const ADVERTISING_CHANNEL_TYPE_HOTEL = 'HOTEL';
  
  public const ADVERTISING_CHANNEL_TYPE_VIDEO = 'VIDEO';
  
  public const ADVERTISING_CHANNEL_TYPE_MULTI_CHANNEL = 'MULTI_CHANNEL';
  
  public const ADVERTISING_CHANNEL_TYPE_LOCAL = 'LOCAL';
  
  public const ADVERTISING_CHANNEL_TYPE_SMART = 'SMART';
  
  public const ADVERTISING_CHANNEL_TYPE_PERFORMANCE_MAX = 'PERFORMANCE_MAX';
  
  public const ADVERTISING_CHANNEL_TYPE_LOCAL_SERVICES = 'LOCAL_SERVICES';
  
  public const ADVERTISING_CHANNEL_TYPE_DISCOVERY = 'DISCOVERY';
  
  public const ADVERTISING_CHANNEL_TYPE_TRAVEL = 'TRAVEL';
  
  public const ADVERTISING_CHANNEL_TYPE_SOCIAL = 'SOCIAL';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_ENABLED = 'ENABLED';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_NEW = 'LEARNING_NEW';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_SETTING_CHANGE = 'LEARNING_SETTING_CHANGE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_BUDGET_CHANGE = 'LEARNING_BUDGET_CHANGE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_COMPOSITION_CHANGE = 'LEARNING_COMPOSITION_CHANGE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_CONVERSION_TYPE_CHANGE = 'LEARNING_CONVERSION_TYPE_CHANGE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LEARNING_CONVERSION_SETTING_CHANGE = 'LEARNING_CONVERSION_SETTING_CHANGE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_CPC_BID_CEILING = 'LIMITED_BY_CPC_BID_CEILING';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_CPC_BID_FLOOR = 'LIMITED_BY_CPC_BID_FLOOR';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_DATA = 'LIMITED_BY_DATA';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_BUDGET = 'LIMITED_BY_BUDGET';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_LOW_PRIORITY_SPEND = 'LIMITED_BY_LOW_PRIORITY_SPEND';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_LOW_QUALITY = 'LIMITED_BY_LOW_QUALITY';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_LIMITED_BY_INVENTORY = 'LIMITED_BY_INVENTORY';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MISCONFIGURED_ZERO_ELIGIBILITY = 'MISCONFIGURED_ZERO_ELIGIBILITY';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MISCONFIGURED_CONVERSION_TYPES = 'MISCONFIGURED_CONVERSION_TYPES';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MISCONFIGURED_CONVERSION_SETTINGS = 'MISCONFIGURED_CONVERSION_SETTINGS';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MISCONFIGURED_SHARED_BUDGET = 'MISCONFIGURED_SHARED_BUDGET';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MISCONFIGURED_STRATEGY_TYPE = 'MISCONFIGURED_STRATEGY_TYPE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_PAUSED = 'PAUSED';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_UNAVAILABLE = 'UNAVAILABLE';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MULTIPLE_LEARNING = 'MULTIPLE_LEARNING';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MULTIPLE_LIMITED = 'MULTIPLE_LIMITED';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MULTIPLE_MISCONFIGURED = 'MULTIPLE_MISCONFIGURED';
  
  public const BIDDING_STRATEGY_SYSTEM_STATUS_MULTIPLE = 'MULTIPLE';
  
  public const BIDDING_STRATEGY_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const BIDDING_STRATEGY_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const BIDDING_STRATEGY_TYPE_COMMISSION = 'COMMISSION';
  
  public const BIDDING_STRATEGY_TYPE_ENHANCED_CPC = 'ENHANCED_CPC';
  
  public const BIDDING_STRATEGY_TYPE_INVALID = 'INVALID';
  
  public const BIDDING_STRATEGY_TYPE_MANUAL_CPA = 'MANUAL_CPA';
  
  public const BIDDING_STRATEGY_TYPE_MANUAL_CPC = 'MANUAL_CPC';
  
  public const BIDDING_STRATEGY_TYPE_MANUAL_CPM = 'MANUAL_CPM';
  
  public const BIDDING_STRATEGY_TYPE_MANUAL_CPV = 'MANUAL_CPV';
  
  public const BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSIONS = 'MAXIMIZE_CONVERSIONS';
  
  public const BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSION_VALUE = 'MAXIMIZE_CONVERSION_VALUE';
  
  public const BIDDING_STRATEGY_TYPE_PAGE_ONE_PROMOTED = 'PAGE_ONE_PROMOTED';
  
  public const BIDDING_STRATEGY_TYPE_PERCENT_CPC = 'PERCENT_CPC';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_CPA = 'TARGET_CPA';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_CPM = 'TARGET_CPM';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_IMPRESSION_SHARE = 'TARGET_IMPRESSION_SHARE';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_OUTRANK_SHARE = 'TARGET_OUTRANK_SHARE';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_ROAS = 'TARGET_ROAS';
  
  public const BIDDING_STRATEGY_TYPE_TARGET_SPEND = 'TARGET_SPEND';
  
  public const SERVING_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SERVING_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const SERVING_STATUS_SERVING = 'SERVING';
  
  public const SERVING_STATUS_NONE = 'NONE';
  
  public const SERVING_STATUS_ENDED = 'ENDED';
  
  public const SERVING_STATUS_PENDING = 'PENDING';
  
  public const SERVING_STATUS_SUSPENDED = 'SUSPENDED';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public const STATUS_REMOVED = 'REMOVED';
  protected $collection_key = 'urlCustomParameters';
  
  public $accessibleBiddingStrategy;
  
  public $adServingOptimizationStatus;
  
  public $advertisingChannelSubType;
  
  public $advertisingChannelType;
  
  public $biddingStrategy;
  
  public $biddingStrategySystemStatus;
  
  public $biddingStrategyType;
  
  public $campaignBudget;
  
  public $createTime;
  
  public $creationTime;
  protected $dynamicSearchAdsSettingType = GoogleAdsSearchads360V0ResourcesCampaignDynamicSearchAdsSetting::class;
  protected $dynamicSearchAdsSettingDataType = '';
  
  public $effectiveLabels;
  
  public $endDate;
  
  public $engineId;
  
  public $excludedParentAssetFieldTypes;
  
  public $feedTypes;
  
  public $finalUrlSuffix;
  protected $frequencyCapsType = GoogleAdsSearchads360V0CommonFrequencyCapEntry::class;
  protected $frequencyCapsDataType = 'array';
  protected $geoTargetTypeSettingType = GoogleAdsSearchads360V0ResourcesCampaignGeoTargetTypeSetting::class;
  protected $geoTargetTypeSettingDataType = '';
  
  public $id;
  
  public $labels;
  
  public $lastModifiedTime;
  protected $manualCpaType = GoogleAdsSearchads360V0CommonManualCpa::class;
  protected $manualCpaDataType = '';
  protected $manualCpcType = GoogleAdsSearchads360V0CommonManualCpc::class;
  protected $manualCpcDataType = '';
  protected $manualCpmType = GoogleAdsSearchads360V0CommonManualCpm::class;
  protected $manualCpmDataType = '';
  protected $maximizeConversionValueType = GoogleAdsSearchads360V0CommonMaximizeConversionValue::class;
  protected $maximizeConversionValueDataType = '';
  protected $maximizeConversionsType = GoogleAdsSearchads360V0CommonMaximizeConversions::class;
  protected $maximizeConversionsDataType = '';
  
  public $name;
  protected $networkSettingsType = GoogleAdsSearchads360V0ResourcesCampaignNetworkSettings::class;
  protected $networkSettingsDataType = '';
  protected $optimizationGoalSettingType = GoogleAdsSearchads360V0ResourcesCampaignOptimizationGoalSetting::class;
  protected $optimizationGoalSettingDataType = '';
  protected $percentCpcType = GoogleAdsSearchads360V0CommonPercentCpc::class;
  protected $percentCpcDataType = '';
  protected $realTimeBiddingSettingType = GoogleAdsSearchads360V0CommonRealTimeBiddingSetting::class;
  protected $realTimeBiddingSettingDataType = '';
  
  public $resourceName;
  protected $selectiveOptimizationType = GoogleAdsSearchads360V0ResourcesCampaignSelectiveOptimization::class;
  protected $selectiveOptimizationDataType = '';
  
  public $servingStatus;
  protected $shoppingSettingType = GoogleAdsSearchads360V0ResourcesCampaignShoppingSetting::class;
  protected $shoppingSettingDataType = '';
  
  public $startDate;
  
  public $status;
  protected $targetCpaType = GoogleAdsSearchads360V0CommonTargetCpa::class;
  protected $targetCpaDataType = '';
  protected $targetCpmType = GoogleAdsSearchads360V0CommonTargetCpm::class;
  protected $targetCpmDataType = '';
  protected $targetImpressionShareType = GoogleAdsSearchads360V0CommonTargetImpressionShare::class;
  protected $targetImpressionShareDataType = '';
  protected $targetRoasType = GoogleAdsSearchads360V0CommonTargetRoas::class;
  protected $targetRoasDataType = '';
  protected $targetSpendType = GoogleAdsSearchads360V0CommonTargetSpend::class;
  protected $targetSpendDataType = '';
  protected $trackingSettingType = GoogleAdsSearchads360V0ResourcesCampaignTrackingSetting::class;
  protected $trackingSettingDataType = '';
  
  public $trackingUrlTemplate;
  protected $urlCustomParametersType = GoogleAdsSearchads360V0CommonCustomParameter::class;
  protected $urlCustomParametersDataType = 'array';
  
  public $urlExpansionOptOut;

  
  public function setAccessibleBiddingStrategy($accessibleBiddingStrategy)
  {
    $this->accessibleBiddingStrategy = $accessibleBiddingStrategy;
  }
  
  public function getAccessibleBiddingStrategy()
  {
    return $this->accessibleBiddingStrategy;
  }
  
  public function setAdServingOptimizationStatus($adServingOptimizationStatus)
  {
    $this->adServingOptimizationStatus = $adServingOptimizationStatus;
  }
  
  public function getAdServingOptimizationStatus()
  {
    return $this->adServingOptimizationStatus;
  }
  
  public function setAdvertisingChannelSubType($advertisingChannelSubType)
  {
    $this->advertisingChannelSubType = $advertisingChannelSubType;
  }
  
  public function getAdvertisingChannelSubType()
  {
    return $this->advertisingChannelSubType;
  }
  
  public function setAdvertisingChannelType($advertisingChannelType)
  {
    $this->advertisingChannelType = $advertisingChannelType;
  }
  
  public function getAdvertisingChannelType()
  {
    return $this->advertisingChannelType;
  }
  
  public function setBiddingStrategy($biddingStrategy)
  {
    $this->biddingStrategy = $biddingStrategy;
  }
  
  public function getBiddingStrategy()
  {
    return $this->biddingStrategy;
  }
  
  public function setBiddingStrategySystemStatus($biddingStrategySystemStatus)
  {
    $this->biddingStrategySystemStatus = $biddingStrategySystemStatus;
  }
  
  public function getBiddingStrategySystemStatus()
  {
    return $this->biddingStrategySystemStatus;
  }
  
  public function setBiddingStrategyType($biddingStrategyType)
  {
    $this->biddingStrategyType = $biddingStrategyType;
  }
  
  public function getBiddingStrategyType()
  {
    return $this->biddingStrategyType;
  }
  
  public function setCampaignBudget($campaignBudget)
  {
    $this->campaignBudget = $campaignBudget;
  }
  
  public function getCampaignBudget()
  {
    return $this->campaignBudget;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDynamicSearchAdsSetting(GoogleAdsSearchads360V0ResourcesCampaignDynamicSearchAdsSetting $dynamicSearchAdsSetting)
  {
    $this->dynamicSearchAdsSetting = $dynamicSearchAdsSetting;
  }
  
  public function getDynamicSearchAdsSetting()
  {
    return $this->dynamicSearchAdsSetting;
  }
  
  public function setEffectiveLabels($effectiveLabels)
  {
    $this->effectiveLabels = $effectiveLabels;
  }
  
  public function getEffectiveLabels()
  {
    return $this->effectiveLabels;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setEngineId($engineId)
  {
    $this->engineId = $engineId;
  }
  
  public function getEngineId()
  {
    return $this->engineId;
  }
  
  public function setExcludedParentAssetFieldTypes($excludedParentAssetFieldTypes)
  {
    $this->excludedParentAssetFieldTypes = $excludedParentAssetFieldTypes;
  }
  
  public function getExcludedParentAssetFieldTypes()
  {
    return $this->excludedParentAssetFieldTypes;
  }
  
  public function setFeedTypes($feedTypes)
  {
    $this->feedTypes = $feedTypes;
  }
  
  public function getFeedTypes()
  {
    return $this->feedTypes;
  }
  
  public function setFinalUrlSuffix($finalUrlSuffix)
  {
    $this->finalUrlSuffix = $finalUrlSuffix;
  }
  
  public function getFinalUrlSuffix()
  {
    return $this->finalUrlSuffix;
  }
  
  public function setFrequencyCaps($frequencyCaps)
  {
    $this->frequencyCaps = $frequencyCaps;
  }
  
  public function getFrequencyCaps()
  {
    return $this->frequencyCaps;
  }
  
  public function setGeoTargetTypeSetting(GoogleAdsSearchads360V0ResourcesCampaignGeoTargetTypeSetting $geoTargetTypeSetting)
  {
    $this->geoTargetTypeSetting = $geoTargetTypeSetting;
  }
  
  public function getGeoTargetTypeSetting()
  {
    return $this->geoTargetTypeSetting;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setManualCpa(GoogleAdsSearchads360V0CommonManualCpa $manualCpa)
  {
    $this->manualCpa = $manualCpa;
  }
  
  public function getManualCpa()
  {
    return $this->manualCpa;
  }
  
  public function setManualCpc(GoogleAdsSearchads360V0CommonManualCpc $manualCpc)
  {
    $this->manualCpc = $manualCpc;
  }
  
  public function getManualCpc()
  {
    return $this->manualCpc;
  }
  
  public function setManualCpm(GoogleAdsSearchads360V0CommonManualCpm $manualCpm)
  {
    $this->manualCpm = $manualCpm;
  }
  
  public function getManualCpm()
  {
    return $this->manualCpm;
  }
  
  public function setMaximizeConversionValue(GoogleAdsSearchads360V0CommonMaximizeConversionValue $maximizeConversionValue)
  {
    $this->maximizeConversionValue = $maximizeConversionValue;
  }
  
  public function getMaximizeConversionValue()
  {
    return $this->maximizeConversionValue;
  }
  
  public function setMaximizeConversions(GoogleAdsSearchads360V0CommonMaximizeConversions $maximizeConversions)
  {
    $this->maximizeConversions = $maximizeConversions;
  }
  
  public function getMaximizeConversions()
  {
    return $this->maximizeConversions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkSettings(GoogleAdsSearchads360V0ResourcesCampaignNetworkSettings $networkSettings)
  {
    $this->networkSettings = $networkSettings;
  }
  
  public function getNetworkSettings()
  {
    return $this->networkSettings;
  }
  
  public function setOptimizationGoalSetting(GoogleAdsSearchads360V0ResourcesCampaignOptimizationGoalSetting $optimizationGoalSetting)
  {
    $this->optimizationGoalSetting = $optimizationGoalSetting;
  }
  
  public function getOptimizationGoalSetting()
  {
    return $this->optimizationGoalSetting;
  }
  
  public function setPercentCpc(GoogleAdsSearchads360V0CommonPercentCpc $percentCpc)
  {
    $this->percentCpc = $percentCpc;
  }
  
  public function getPercentCpc()
  {
    return $this->percentCpc;
  }
  
  public function setRealTimeBiddingSetting(GoogleAdsSearchads360V0CommonRealTimeBiddingSetting $realTimeBiddingSetting)
  {
    $this->realTimeBiddingSetting = $realTimeBiddingSetting;
  }
  
  public function getRealTimeBiddingSetting()
  {
    return $this->realTimeBiddingSetting;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSelectiveOptimization(GoogleAdsSearchads360V0ResourcesCampaignSelectiveOptimization $selectiveOptimization)
  {
    $this->selectiveOptimization = $selectiveOptimization;
  }
  
  public function getSelectiveOptimization()
  {
    return $this->selectiveOptimization;
  }
  
  public function setServingStatus($servingStatus)
  {
    $this->servingStatus = $servingStatus;
  }
  
  public function getServingStatus()
  {
    return $this->servingStatus;
  }
  
  public function setShoppingSetting(GoogleAdsSearchads360V0ResourcesCampaignShoppingSetting $shoppingSetting)
  {
    $this->shoppingSetting = $shoppingSetting;
  }
  
  public function getShoppingSetting()
  {
    return $this->shoppingSetting;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetCpa(GoogleAdsSearchads360V0CommonTargetCpa $targetCpa)
  {
    $this->targetCpa = $targetCpa;
  }
  
  public function getTargetCpa()
  {
    return $this->targetCpa;
  }
  
  public function setTargetCpm(GoogleAdsSearchads360V0CommonTargetCpm $targetCpm)
  {
    $this->targetCpm = $targetCpm;
  }
  
  public function getTargetCpm()
  {
    return $this->targetCpm;
  }
  
  public function setTargetImpressionShare(GoogleAdsSearchads360V0CommonTargetImpressionShare $targetImpressionShare)
  {
    $this->targetImpressionShare = $targetImpressionShare;
  }
  
  public function getTargetImpressionShare()
  {
    return $this->targetImpressionShare;
  }
  
  public function setTargetRoas(GoogleAdsSearchads360V0CommonTargetRoas $targetRoas)
  {
    $this->targetRoas = $targetRoas;
  }
  
  public function getTargetRoas()
  {
    return $this->targetRoas;
  }
  
  public function setTargetSpend(GoogleAdsSearchads360V0CommonTargetSpend $targetSpend)
  {
    $this->targetSpend = $targetSpend;
  }
  
  public function getTargetSpend()
  {
    return $this->targetSpend;
  }
  
  public function setTrackingSetting(GoogleAdsSearchads360V0ResourcesCampaignTrackingSetting $trackingSetting)
  {
    $this->trackingSetting = $trackingSetting;
  }
  
  public function getTrackingSetting()
  {
    return $this->trackingSetting;
  }
  
  public function setTrackingUrlTemplate($trackingUrlTemplate)
  {
    $this->trackingUrlTemplate = $trackingUrlTemplate;
  }
  
  public function getTrackingUrlTemplate()
  {
    return $this->trackingUrlTemplate;
  }
  
  public function setUrlCustomParameters($urlCustomParameters)
  {
    $this->urlCustomParameters = $urlCustomParameters;
  }
  
  public function getUrlCustomParameters()
  {
    return $this->urlCustomParameters;
  }
  
  public function setUrlExpansionOptOut($urlExpansionOptOut)
  {
    $this->urlExpansionOptOut = $urlExpansionOptOut;
  }
  
  public function getUrlExpansionOptOut()
  {
    return $this->urlExpansionOptOut;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaign::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaign');
