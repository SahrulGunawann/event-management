<?php


namespace Google\Service\DisplayVideo;

class Creative extends \Google\Collection
{
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_UNSPECIFIED = 'CREATIVE_TYPE_UNSPECIFIED';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_STANDARD = 'CREATIVE_TYPE_STANDARD';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_EXPANDABLE = 'CREATIVE_TYPE_EXPANDABLE';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_VIDEO = 'CREATIVE_TYPE_VIDEO';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_NATIVE = 'CREATIVE_TYPE_NATIVE';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_TEMPLATED_APP_INSTALL = 'CREATIVE_TYPE_TEMPLATED_APP_INSTALL';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_NATIVE_SITE_SQUARE = 'CREATIVE_TYPE_NATIVE_SITE_SQUARE';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_TEMPLATED_APP_INSTALL_INTERSTITIAL = 'CREATIVE_TYPE_TEMPLATED_APP_INSTALL_INTERSTITIAL';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_LIGHTBOX = 'CREATIVE_TYPE_LIGHTBOX';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_NATIVE_APP_INSTALL = 'CREATIVE_TYPE_NATIVE_APP_INSTALL';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_NATIVE_APP_INSTALL_SQUARE = 'CREATIVE_TYPE_NATIVE_APP_INSTALL_SQUARE';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_AUDIO = 'CREATIVE_TYPE_AUDIO';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_PUBLISHER_HOSTED = 'CREATIVE_TYPE_PUBLISHER_HOSTED';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_NATIVE_VIDEO = 'CREATIVE_TYPE_NATIVE_VIDEO';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_TEMPLATED_APP_INSTALL_VIDEO = 'CREATIVE_TYPE_TEMPLATED_APP_INSTALL_VIDEO';
  
  public const CREATIVE_TYPE_CREATIVE_TYPE_ASSET_BASED_CREATIVE = 'CREATIVE_TYPE_ASSET_BASED_CREATIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_UNSPECIFIED = 'EXPANDING_DIRECTION_UNSPECIFIED';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_NONE = 'EXPANDING_DIRECTION_NONE';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_UP = 'EXPANDING_DIRECTION_UP';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_DOWN = 'EXPANDING_DIRECTION_DOWN';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_LEFT = 'EXPANDING_DIRECTION_LEFT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_RIGHT = 'EXPANDING_DIRECTION_RIGHT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_UP_AND_LEFT = 'EXPANDING_DIRECTION_UP_AND_LEFT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_UP_AND_RIGHT = 'EXPANDING_DIRECTION_UP_AND_RIGHT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_DOWN_AND_LEFT = 'EXPANDING_DIRECTION_DOWN_AND_LEFT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_DOWN_AND_RIGHT = 'EXPANDING_DIRECTION_DOWN_AND_RIGHT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_UP_OR_DOWN = 'EXPANDING_DIRECTION_UP_OR_DOWN';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_LEFT_OR_RIGHT = 'EXPANDING_DIRECTION_LEFT_OR_RIGHT';
  
  public const EXPANDING_DIRECTION_EXPANDING_DIRECTION_ANY_DIAGONAL = 'EXPANDING_DIRECTION_ANY_DIAGONAL';
  
  public const HOSTING_SOURCE_HOSTING_SOURCE_UNSPECIFIED = 'HOSTING_SOURCE_UNSPECIFIED';
  
  public const HOSTING_SOURCE_HOSTING_SOURCE_CM = 'HOSTING_SOURCE_CM';
  
  public const HOSTING_SOURCE_HOSTING_SOURCE_THIRD_PARTY = 'HOSTING_SOURCE_THIRD_PARTY';
  
  public const HOSTING_SOURCE_HOSTING_SOURCE_HOSTED = 'HOSTING_SOURCE_HOSTED';
  
  public const HOSTING_SOURCE_HOSTING_SOURCE_RICH_MEDIA = 'HOSTING_SOURCE_RICH_MEDIA';
  protected $collection_key = 'transcodes';
  protected $additionalDimensionsType = Dimensions::class;
  protected $additionalDimensionsDataType = 'array';
  
  public $advertiserId;
  
  public $appendedTag;
  protected $assetsType = AssetAssociation::class;
  protected $assetsDataType = 'array';
  
  public $cmPlacementId;
  protected $cmTrackingAdType = CmTrackingAd::class;
  protected $cmTrackingAdDataType = '';
  
  public $companionCreativeIds;
  protected $counterEventsType = CounterEvent::class;
  protected $counterEventsDataType = 'array';
  
  public $createTime;
  
  public $creativeAttributes;
  
  public $creativeId;
  
  public $creativeType;
  protected $dimensionsType = Dimensions::class;
  protected $dimensionsDataType = '';
  
  public $displayName;
  
  public $dynamic;
  
  public $entityStatus;
  protected $exitEventsType = ExitEvent::class;
  protected $exitEventsDataType = 'array';
  
  public $expandOnHover;
  
  public $expandingDirection;
  
  public $hostingSource;
  
  public $html5Video;
  
  public $iasCampaignMonitoring;
  
  public $integrationCode;
  
  public $jsTrackerUrl;
  
  public $lineItemIds;
  
  public $mediaDuration;
  
  public $mp3Audio;
  
  public $name;
  
  public $notes;
  protected $obaIconType = ObaIcon::class;
  protected $obaIconDataType = '';
  
  public $oggAudio;
  protected $progressOffsetType = AudioVideoOffset::class;
  protected $progressOffsetDataType = '';
  
  public $requireHtml5;
  
  public $requireMraid;
  
  public $requirePingForAttribution;
  protected $reviewStatusType = ReviewStatusInfo::class;
  protected $reviewStatusDataType = '';
  protected $skipOffsetType = AudioVideoOffset::class;
  protected $skipOffsetDataType = '';
  
  public $skippable;
  
  public $thirdPartyTag;
  protected $thirdPartyUrlsType = ThirdPartyUrl::class;
  protected $thirdPartyUrlsDataType = 'array';
  protected $timerEventsType = TimerEvent::class;
  protected $timerEventsDataType = 'array';
  
  public $trackerUrls;
  protected $transcodesType = Transcode::class;
  protected $transcodesDataType = 'array';
  protected $universalAdIdType = UniversalAdId::class;
  protected $universalAdIdDataType = '';
  
  public $updateTime;
  
  public $vastTagUrl;
  
  public $vpaid;

  
  public function setAdditionalDimensions($additionalDimensions)
  {
    $this->additionalDimensions = $additionalDimensions;
  }
  
  public function getAdditionalDimensions()
  {
    return $this->additionalDimensions;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAppendedTag($appendedTag)
  {
    $this->appendedTag = $appendedTag;
  }
  
  public function getAppendedTag()
  {
    return $this->appendedTag;
  }
  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setCmPlacementId($cmPlacementId)
  {
    $this->cmPlacementId = $cmPlacementId;
  }
  
  public function getCmPlacementId()
  {
    return $this->cmPlacementId;
  }
  
  public function setCmTrackingAd(CmTrackingAd $cmTrackingAd)
  {
    $this->cmTrackingAd = $cmTrackingAd;
  }
  
  public function getCmTrackingAd()
  {
    return $this->cmTrackingAd;
  }
  
  public function setCompanionCreativeIds($companionCreativeIds)
  {
    $this->companionCreativeIds = $companionCreativeIds;
  }
  
  public function getCompanionCreativeIds()
  {
    return $this->companionCreativeIds;
  }
  
  public function setCounterEvents($counterEvents)
  {
    $this->counterEvents = $counterEvents;
  }
  
  public function getCounterEvents()
  {
    return $this->counterEvents;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreativeAttributes($creativeAttributes)
  {
    $this->creativeAttributes = $creativeAttributes;
  }
  
  public function getCreativeAttributes()
  {
    return $this->creativeAttributes;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setCreativeType($creativeType)
  {
    $this->creativeType = $creativeType;
  }
  
  public function getCreativeType()
  {
    return $this->creativeType;
  }
  
  public function setDimensions(Dimensions $dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDynamic($dynamic)
  {
    $this->dynamic = $dynamic;
  }
  
  public function getDynamic()
  {
    return $this->dynamic;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setExitEvents($exitEvents)
  {
    $this->exitEvents = $exitEvents;
  }
  
  public function getExitEvents()
  {
    return $this->exitEvents;
  }
  
  public function setExpandOnHover($expandOnHover)
  {
    $this->expandOnHover = $expandOnHover;
  }
  
  public function getExpandOnHover()
  {
    return $this->expandOnHover;
  }
  
  public function setExpandingDirection($expandingDirection)
  {
    $this->expandingDirection = $expandingDirection;
  }
  
  public function getExpandingDirection()
  {
    return $this->expandingDirection;
  }
  
  public function setHostingSource($hostingSource)
  {
    $this->hostingSource = $hostingSource;
  }
  
  public function getHostingSource()
  {
    return $this->hostingSource;
  }
  
  public function setHtml5Video($html5Video)
  {
    $this->html5Video = $html5Video;
  }
  
  public function getHtml5Video()
  {
    return $this->html5Video;
  }
  
  public function setIasCampaignMonitoring($iasCampaignMonitoring)
  {
    $this->iasCampaignMonitoring = $iasCampaignMonitoring;
  }
  
  public function getIasCampaignMonitoring()
  {
    return $this->iasCampaignMonitoring;
  }
  
  public function setIntegrationCode($integrationCode)
  {
    $this->integrationCode = $integrationCode;
  }
  
  public function getIntegrationCode()
  {
    return $this->integrationCode;
  }
  
  public function setJsTrackerUrl($jsTrackerUrl)
  {
    $this->jsTrackerUrl = $jsTrackerUrl;
  }
  
  public function getJsTrackerUrl()
  {
    return $this->jsTrackerUrl;
  }
  
  public function setLineItemIds($lineItemIds)
  {
    $this->lineItemIds = $lineItemIds;
  }
  
  public function getLineItemIds()
  {
    return $this->lineItemIds;
  }
  
  public function setMediaDuration($mediaDuration)
  {
    $this->mediaDuration = $mediaDuration;
  }
  
  public function getMediaDuration()
  {
    return $this->mediaDuration;
  }
  
  public function setMp3Audio($mp3Audio)
  {
    $this->mp3Audio = $mp3Audio;
  }
  
  public function getMp3Audio()
  {
    return $this->mp3Audio;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setObaIcon(ObaIcon $obaIcon)
  {
    $this->obaIcon = $obaIcon;
  }
  
  public function getObaIcon()
  {
    return $this->obaIcon;
  }
  
  public function setOggAudio($oggAudio)
  {
    $this->oggAudio = $oggAudio;
  }
  
  public function getOggAudio()
  {
    return $this->oggAudio;
  }
  
  public function setProgressOffset(AudioVideoOffset $progressOffset)
  {
    $this->progressOffset = $progressOffset;
  }
  
  public function getProgressOffset()
  {
    return $this->progressOffset;
  }
  
  public function setRequireHtml5($requireHtml5)
  {
    $this->requireHtml5 = $requireHtml5;
  }
  
  public function getRequireHtml5()
  {
    return $this->requireHtml5;
  }
  
  public function setRequireMraid($requireMraid)
  {
    $this->requireMraid = $requireMraid;
  }
  
  public function getRequireMraid()
  {
    return $this->requireMraid;
  }
  
  public function setRequirePingForAttribution($requirePingForAttribution)
  {
    $this->requirePingForAttribution = $requirePingForAttribution;
  }
  
  public function getRequirePingForAttribution()
  {
    return $this->requirePingForAttribution;
  }
  
  public function setReviewStatus(ReviewStatusInfo $reviewStatus)
  {
    $this->reviewStatus = $reviewStatus;
  }
  
  public function getReviewStatus()
  {
    return $this->reviewStatus;
  }
  
  public function setSkipOffset(AudioVideoOffset $skipOffset)
  {
    $this->skipOffset = $skipOffset;
  }
  
  public function getSkipOffset()
  {
    return $this->skipOffset;
  }
  
  public function setSkippable($skippable)
  {
    $this->skippable = $skippable;
  }
  
  public function getSkippable()
  {
    return $this->skippable;
  }
  
  public function setThirdPartyTag($thirdPartyTag)
  {
    $this->thirdPartyTag = $thirdPartyTag;
  }
  
  public function getThirdPartyTag()
  {
    return $this->thirdPartyTag;
  }
  
  public function setThirdPartyUrls($thirdPartyUrls)
  {
    $this->thirdPartyUrls = $thirdPartyUrls;
  }
  
  public function getThirdPartyUrls()
  {
    return $this->thirdPartyUrls;
  }
  
  public function setTimerEvents($timerEvents)
  {
    $this->timerEvents = $timerEvents;
  }
  
  public function getTimerEvents()
  {
    return $this->timerEvents;
  }
  
  public function setTrackerUrls($trackerUrls)
  {
    $this->trackerUrls = $trackerUrls;
  }
  
  public function getTrackerUrls()
  {
    return $this->trackerUrls;
  }
  
  public function setTranscodes($transcodes)
  {
    $this->transcodes = $transcodes;
  }
  
  public function getTranscodes()
  {
    return $this->transcodes;
  }
  
  public function setUniversalAdId(UniversalAdId $universalAdId)
  {
    $this->universalAdId = $universalAdId;
  }
  
  public function getUniversalAdId()
  {
    return $this->universalAdId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVastTagUrl($vastTagUrl)
  {
    $this->vastTagUrl = $vastTagUrl;
  }
  
  public function getVastTagUrl()
  {
    return $this->vastTagUrl;
  }
  
  public function setVpaid($vpaid)
  {
    $this->vpaid = $vpaid;
  }
  
  public function getVpaid()
  {
    return $this->vpaid;
  }
}


class_alias(Creative::class, 'Google_Service_DisplayVideo_Creative');
