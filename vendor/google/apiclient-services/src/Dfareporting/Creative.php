<?php


namespace Google\Service\Dfareporting;

class Creative extends \Google\Collection
{
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_FLASH = 'ARTWORK_TYPE_FLASH';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_HTML5 = 'ARTWORK_TYPE_HTML5';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_MIXED = 'ARTWORK_TYPE_MIXED';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_IMAGE = 'ARTWORK_TYPE_IMAGE';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_DCM = 'CREATIVE_AUTHORING_SOURCE_DCM';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_DBM = 'CREATIVE_AUTHORING_SOURCE_DBM';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_STUDIO = 'CREATIVE_AUTHORING_SOURCE_STUDIO';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_GWD = 'CREATIVE_AUTHORING_SOURCE_GWD';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_ACS = 'CREATIVE_AUTHORING_SOURCE_ACS';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_ADOBE = 'CREATIVE_AUTHORING_SOURCE_ADOBE';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_TYPEFACE_AI = 'CREATIVE_AUTHORING_SOURCE_TYPEFACE_AI';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_REMBRAND = 'CREATIVE_AUTHORING_SOURCE_REMBRAND';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_TRACKTO_STUDIO = 'CREATIVE_AUTHORING_SOURCE_TRACKTO_STUDIO';
  
  public const AUTHORING_SOURCE_CREATIVE_AUTHORING_SOURCE_BORNLOGIC = 'CREATIVE_AUTHORING_SOURCE_BORNLOGIC';
  public const AUTHORING_TOOL_NINJA = 'NINJA';
  public const AUTHORING_TOOL_SWIFFY = 'SWIFFY';
  public const TYPE_IMAGE = 'IMAGE';
  public const TYPE_DISPLAY_REDIRECT = 'DISPLAY_REDIRECT';
  public const TYPE_CUSTOM_DISPLAY = 'CUSTOM_DISPLAY';
  public const TYPE_INTERNAL_REDIRECT = 'INTERNAL_REDIRECT';
  public const TYPE_CUSTOM_DISPLAY_INTERSTITIAL = 'CUSTOM_DISPLAY_INTERSTITIAL';
  public const TYPE_INTERSTITIAL_INTERNAL_REDIRECT = 'INTERSTITIAL_INTERNAL_REDIRECT';
  public const TYPE_TRACKING_TEXT = 'TRACKING_TEXT';
  public const TYPE_RICH_MEDIA_DISPLAY_BANNER = 'RICH_MEDIA_DISPLAY_BANNER';
  public const TYPE_RICH_MEDIA_INPAGE_FLOATING = 'RICH_MEDIA_INPAGE_FLOATING';
  public const TYPE_RICH_MEDIA_IM_EXPAND = 'RICH_MEDIA_IM_EXPAND';
  public const TYPE_RICH_MEDIA_DISPLAY_EXPANDING = 'RICH_MEDIA_DISPLAY_EXPANDING';
  public const TYPE_RICH_MEDIA_DISPLAY_INTERSTITIAL = 'RICH_MEDIA_DISPLAY_INTERSTITIAL';
  public const TYPE_RICH_MEDIA_DISPLAY_MULTI_FLOATING_INTERSTITIAL = 'RICH_MEDIA_DISPLAY_MULTI_FLOATING_INTERSTITIAL';
  public const TYPE_RICH_MEDIA_MOBILE_IN_APP = 'RICH_MEDIA_MOBILE_IN_APP';
  public const TYPE_FLASH_INPAGE = 'FLASH_INPAGE';
  public const TYPE_INSTREAM_VIDEO = 'INSTREAM_VIDEO';
  public const TYPE_VPAID_LINEAR_VIDEO = 'VPAID_LINEAR_VIDEO';
  public const TYPE_VPAID_NON_LINEAR_VIDEO = 'VPAID_NON_LINEAR_VIDEO';
  public const TYPE_INSTREAM_VIDEO_REDIRECT = 'INSTREAM_VIDEO_REDIRECT';
  public const TYPE_RICH_MEDIA_PEEL_DOWN = 'RICH_MEDIA_PEEL_DOWN';
  public const TYPE_HTML5_BANNER = 'HTML5_BANNER';
  public const TYPE_DISPLAY = 'DISPLAY';
  public const TYPE_DISPLAY_IMAGE_GALLERY = 'DISPLAY_IMAGE_GALLERY';
  public const TYPE_BRAND_SAFE_DEFAULT_INSTREAM_VIDEO = 'BRAND_SAFE_DEFAULT_INSTREAM_VIDEO';
  public const TYPE_INSTREAM_AUDIO = 'INSTREAM_AUDIO';
  protected $collection_key = 'timerCustomEvents';
  
  public $accountId;
  
  public $active;
  
  public $adParameters;
  
  public $adTagKeys;
  protected $additionalSizesType = Size::class;
  protected $additionalSizesDataType = 'array';
  
  public $advertiserId;
  
  public $allowScriptAccess;
  
  public $archived;
  
  public $artworkType;
  
  public $authoringSource;
  
  public $authoringTool;
  
  public $autoAdvanceImages;
  
  public $backgroundColor;
  protected $backupImageClickThroughUrlType = CreativeClickThroughUrl::class;
  protected $backupImageClickThroughUrlDataType = '';
  
  public $backupImageFeatures;
  
  public $backupImageReportingLabel;
  protected $backupImageTargetWindowType = TargetWindow::class;
  protected $backupImageTargetWindowDataType = '';
  protected $clickTagsType = ClickTag::class;
  protected $clickTagsDataType = 'array';
  
  public $commercialId;
  
  public $companionCreatives;
  
  public $compatibility;
  
  public $convertFlashToHtml5;
  protected $counterCustomEventsType = CreativeCustomEvent::class;
  protected $counterCustomEventsDataType = 'array';
  protected $creativeAssetsType = CreativeAsset::class;
  protected $creativeAssetsDataType = 'array';
  protected $creativeFieldAssignmentsType = CreativeFieldAssignment::class;
  protected $creativeFieldAssignmentsDataType = 'array';
  
  public $customKeyValues;
  protected $exitCustomEventsType = CreativeCustomEvent::class;
  protected $exitCustomEventsDataType = 'array';
  protected $fsCommandType = FsCommand::class;
  protected $fsCommandDataType = '';
  
  public $htmlCode;
  
  public $htmlCodeLocked;
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $kind;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $latestTraffickedCreativeId;
  
  public $mediaDescription;
  
  public $mediaDuration;
  
  public $name;
  protected $obaIconType = ObaIcon::class;
  protected $obaIconDataType = '';
  
  public $overrideCss;
  protected $progressOffsetType = VideoOffset::class;
  protected $progressOffsetDataType = '';
  
  public $redirectUrl;
  
  public $renderingId;
  protected $renderingIdDimensionValueType = DimensionValue::class;
  protected $renderingIdDimensionValueDataType = '';
  
  public $requiredFlashPluginVersion;
  
  public $requiredFlashVersion;
  protected $sizeType = Size::class;
  protected $sizeDataType = '';
  protected $skipOffsetType = VideoOffset::class;
  protected $skipOffsetDataType = '';
  
  public $skippable;
  
  public $sslCompliant;
  
  public $sslOverride;
  
  public $studioAdvertiserId;
  
  public $studioCreativeId;
  
  public $studioTraffickedCreativeId;
  
  public $subaccountId;
  
  public $thirdPartyBackupImageImpressionsUrl;
  
  public $thirdPartyRichMediaImpressionsUrl;
  protected $thirdPartyUrlsType = ThirdPartyTrackingUrl::class;
  protected $thirdPartyUrlsDataType = 'array';
  protected $timerCustomEventsType = CreativeCustomEvent::class;
  protected $timerCustomEventsDataType = 'array';
  
  public $totalFileSize;
  
  public $type;
  protected $universalAdIdType = UniversalAdId::class;
  protected $universalAdIdDataType = '';
  
  public $version;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setAdParameters($adParameters)
  {
    $this->adParameters = $adParameters;
  }
  
  public function getAdParameters()
  {
    return $this->adParameters;
  }
  
  public function setAdTagKeys($adTagKeys)
  {
    $this->adTagKeys = $adTagKeys;
  }
  
  public function getAdTagKeys()
  {
    return $this->adTagKeys;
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
  
  public function setAllowScriptAccess($allowScriptAccess)
  {
    $this->allowScriptAccess = $allowScriptAccess;
  }
  
  public function getAllowScriptAccess()
  {
    return $this->allowScriptAccess;
  }
  
  public function setArchived($archived)
  {
    $this->archived = $archived;
  }
  
  public function getArchived()
  {
    return $this->archived;
  }
  
  public function setArtworkType($artworkType)
  {
    $this->artworkType = $artworkType;
  }
  
  public function getArtworkType()
  {
    return $this->artworkType;
  }
  
  public function setAuthoringSource($authoringSource)
  {
    $this->authoringSource = $authoringSource;
  }
  
  public function getAuthoringSource()
  {
    return $this->authoringSource;
  }
  
  public function setAuthoringTool($authoringTool)
  {
    $this->authoringTool = $authoringTool;
  }
  
  public function getAuthoringTool()
  {
    return $this->authoringTool;
  }
  
  public function setAutoAdvanceImages($autoAdvanceImages)
  {
    $this->autoAdvanceImages = $autoAdvanceImages;
  }
  
  public function getAutoAdvanceImages()
  {
    return $this->autoAdvanceImages;
  }
  
  public function setBackgroundColor($backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBackupImageClickThroughUrl(CreativeClickThroughUrl $backupImageClickThroughUrl)
  {
    $this->backupImageClickThroughUrl = $backupImageClickThroughUrl;
  }
  
  public function getBackupImageClickThroughUrl()
  {
    return $this->backupImageClickThroughUrl;
  }
  
  public function setBackupImageFeatures($backupImageFeatures)
  {
    $this->backupImageFeatures = $backupImageFeatures;
  }
  
  public function getBackupImageFeatures()
  {
    return $this->backupImageFeatures;
  }
  
  public function setBackupImageReportingLabel($backupImageReportingLabel)
  {
    $this->backupImageReportingLabel = $backupImageReportingLabel;
  }
  
  public function getBackupImageReportingLabel()
  {
    return $this->backupImageReportingLabel;
  }
  
  public function setBackupImageTargetWindow(TargetWindow $backupImageTargetWindow)
  {
    $this->backupImageTargetWindow = $backupImageTargetWindow;
  }
  
  public function getBackupImageTargetWindow()
  {
    return $this->backupImageTargetWindow;
  }
  
  public function setClickTags($clickTags)
  {
    $this->clickTags = $clickTags;
  }
  
  public function getClickTags()
  {
    return $this->clickTags;
  }
  
  public function setCommercialId($commercialId)
  {
    $this->commercialId = $commercialId;
  }
  
  public function getCommercialId()
  {
    return $this->commercialId;
  }
  
  public function setCompanionCreatives($companionCreatives)
  {
    $this->companionCreatives = $companionCreatives;
  }
  
  public function getCompanionCreatives()
  {
    return $this->companionCreatives;
  }
  
  public function setCompatibility($compatibility)
  {
    $this->compatibility = $compatibility;
  }
  
  public function getCompatibility()
  {
    return $this->compatibility;
  }
  
  public function setConvertFlashToHtml5($convertFlashToHtml5)
  {
    $this->convertFlashToHtml5 = $convertFlashToHtml5;
  }
  
  public function getConvertFlashToHtml5()
  {
    return $this->convertFlashToHtml5;
  }
  
  public function setCounterCustomEvents($counterCustomEvents)
  {
    $this->counterCustomEvents = $counterCustomEvents;
  }
  
  public function getCounterCustomEvents()
  {
    return $this->counterCustomEvents;
  }
  
  public function setCreativeAssets($creativeAssets)
  {
    $this->creativeAssets = $creativeAssets;
  }
  
  public function getCreativeAssets()
  {
    return $this->creativeAssets;
  }
  
  public function setCreativeFieldAssignments($creativeFieldAssignments)
  {
    $this->creativeFieldAssignments = $creativeFieldAssignments;
  }
  
  public function getCreativeFieldAssignments()
  {
    return $this->creativeFieldAssignments;
  }
  
  public function setCustomKeyValues($customKeyValues)
  {
    $this->customKeyValues = $customKeyValues;
  }
  
  public function getCustomKeyValues()
  {
    return $this->customKeyValues;
  }
  
  public function setExitCustomEvents($exitCustomEvents)
  {
    $this->exitCustomEvents = $exitCustomEvents;
  }
  
  public function getExitCustomEvents()
  {
    return $this->exitCustomEvents;
  }
  
  public function setFsCommand(FsCommand $fsCommand)
  {
    $this->fsCommand = $fsCommand;
  }
  
  public function getFsCommand()
  {
    return $this->fsCommand;
  }
  
  public function setHtmlCode($htmlCode)
  {
    $this->htmlCode = $htmlCode;
  }
  
  public function getHtmlCode()
  {
    return $this->htmlCode;
  }
  
  public function setHtmlCodeLocked($htmlCodeLocked)
  {
    $this->htmlCodeLocked = $htmlCodeLocked;
  }
  
  public function getHtmlCodeLocked()
  {
    return $this->htmlCodeLocked;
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
  
  public function setLatestTraffickedCreativeId($latestTraffickedCreativeId)
  {
    $this->latestTraffickedCreativeId = $latestTraffickedCreativeId;
  }
  
  public function getLatestTraffickedCreativeId()
  {
    return $this->latestTraffickedCreativeId;
  }
  
  public function setMediaDescription($mediaDescription)
  {
    $this->mediaDescription = $mediaDescription;
  }
  
  public function getMediaDescription()
  {
    return $this->mediaDescription;
  }
  
  public function setMediaDuration($mediaDuration)
  {
    $this->mediaDuration = $mediaDuration;
  }
  
  public function getMediaDuration()
  {
    return $this->mediaDuration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObaIcon(ObaIcon $obaIcon)
  {
    $this->obaIcon = $obaIcon;
  }
  
  public function getObaIcon()
  {
    return $this->obaIcon;
  }
  
  public function setOverrideCss($overrideCss)
  {
    $this->overrideCss = $overrideCss;
  }
  
  public function getOverrideCss()
  {
    return $this->overrideCss;
  }
  
  public function setProgressOffset(VideoOffset $progressOffset)
  {
    $this->progressOffset = $progressOffset;
  }
  
  public function getProgressOffset()
  {
    return $this->progressOffset;
  }
  
  public function setRedirectUrl($redirectUrl)
  {
    $this->redirectUrl = $redirectUrl;
  }
  
  public function getRedirectUrl()
  {
    return $this->redirectUrl;
  }
  
  public function setRenderingId($renderingId)
  {
    $this->renderingId = $renderingId;
  }
  
  public function getRenderingId()
  {
    return $this->renderingId;
  }
  
  public function setRenderingIdDimensionValue(DimensionValue $renderingIdDimensionValue)
  {
    $this->renderingIdDimensionValue = $renderingIdDimensionValue;
  }
  
  public function getRenderingIdDimensionValue()
  {
    return $this->renderingIdDimensionValue;
  }
  
  public function setRequiredFlashPluginVersion($requiredFlashPluginVersion)
  {
    $this->requiredFlashPluginVersion = $requiredFlashPluginVersion;
  }
  
  public function getRequiredFlashPluginVersion()
  {
    return $this->requiredFlashPluginVersion;
  }
  
  public function setRequiredFlashVersion($requiredFlashVersion)
  {
    $this->requiredFlashVersion = $requiredFlashVersion;
  }
  
  public function getRequiredFlashVersion()
  {
    return $this->requiredFlashVersion;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSkipOffset(VideoOffset $skipOffset)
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
  
  public function setSslCompliant($sslCompliant)
  {
    $this->sslCompliant = $sslCompliant;
  }
  
  public function getSslCompliant()
  {
    return $this->sslCompliant;
  }
  
  public function setSslOverride($sslOverride)
  {
    $this->sslOverride = $sslOverride;
  }
  
  public function getSslOverride()
  {
    return $this->sslOverride;
  }
  
  public function setStudioAdvertiserId($studioAdvertiserId)
  {
    $this->studioAdvertiserId = $studioAdvertiserId;
  }
  
  public function getStudioAdvertiserId()
  {
    return $this->studioAdvertiserId;
  }
  
  public function setStudioCreativeId($studioCreativeId)
  {
    $this->studioCreativeId = $studioCreativeId;
  }
  
  public function getStudioCreativeId()
  {
    return $this->studioCreativeId;
  }
  
  public function setStudioTraffickedCreativeId($studioTraffickedCreativeId)
  {
    $this->studioTraffickedCreativeId = $studioTraffickedCreativeId;
  }
  
  public function getStudioTraffickedCreativeId()
  {
    return $this->studioTraffickedCreativeId;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setThirdPartyBackupImageImpressionsUrl($thirdPartyBackupImageImpressionsUrl)
  {
    $this->thirdPartyBackupImageImpressionsUrl = $thirdPartyBackupImageImpressionsUrl;
  }
  
  public function getThirdPartyBackupImageImpressionsUrl()
  {
    return $this->thirdPartyBackupImageImpressionsUrl;
  }
  
  public function setThirdPartyRichMediaImpressionsUrl($thirdPartyRichMediaImpressionsUrl)
  {
    $this->thirdPartyRichMediaImpressionsUrl = $thirdPartyRichMediaImpressionsUrl;
  }
  
  public function getThirdPartyRichMediaImpressionsUrl()
  {
    return $this->thirdPartyRichMediaImpressionsUrl;
  }
  
  public function setThirdPartyUrls($thirdPartyUrls)
  {
    $this->thirdPartyUrls = $thirdPartyUrls;
  }
  
  public function getThirdPartyUrls()
  {
    return $this->thirdPartyUrls;
  }
  
  public function setTimerCustomEvents($timerCustomEvents)
  {
    $this->timerCustomEvents = $timerCustomEvents;
  }
  
  public function getTimerCustomEvents()
  {
    return $this->timerCustomEvents;
  }
  
  public function setTotalFileSize($totalFileSize)
  {
    $this->totalFileSize = $totalFileSize;
  }
  
  public function getTotalFileSize()
  {
    return $this->totalFileSize;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUniversalAdId(UniversalAdId $universalAdId)
  {
    $this->universalAdId = $universalAdId;
  }
  
  public function getUniversalAdId()
  {
    return $this->universalAdId;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Creative::class, 'Google_Service_Dfareporting_Creative');
