<?php


namespace Google\Service\DisplayVideo;

class YoutubeAndPartnersSettings extends \Google\Collection
{
  
  public const CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_UNSPECIFIED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_UNSPECIFIED';
  
  public const CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_STANDARD = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_STANDARD';
  
  public const CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_EXPANDED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_EXPANDED';
  
  public const CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_LIMITED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_LIMITED';
  
  public const EFFECTIVE_CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_UNSPECIFIED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_UNSPECIFIED';
  
  public const EFFECTIVE_CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_STANDARD = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_STANDARD';
  
  public const EFFECTIVE_CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_EXPANDED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_EXPANDED';
  
  public const EFFECTIVE_CONTENT_CATEGORY_YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_LIMITED = 'YOUTUBE_AND_PARTNERS_CONTENT_CATEGORY_LIMITED';
  protected $collection_key = 'relatedVideoIds';
  
  public $contentCategory;
  
  public $effectiveContentCategory;
  protected $inventorySourceSettingsType = YoutubeAndPartnersInventorySourceConfig::class;
  protected $inventorySourceSettingsDataType = '';
  
  public $leadFormId;
  
  public $linkedMerchantId;
  
  public $relatedVideoIds;
  protected $targetFrequencyType = TargetFrequency::class;
  protected $targetFrequencyDataType = '';
  protected $thirdPartyMeasurementConfigsType = ThirdPartyMeasurementConfigs::class;
  protected $thirdPartyMeasurementConfigsDataType = '';
  protected $videoAdInventoryControlType = VideoAdInventoryControl::class;
  protected $videoAdInventoryControlDataType = '';
  protected $videoAdSequenceSettingsType = VideoAdSequenceSettings::class;
  protected $videoAdSequenceSettingsDataType = '';
  protected $viewFrequencyCapType = FrequencyCap::class;
  protected $viewFrequencyCapDataType = '';

  
  public function setContentCategory($contentCategory)
  {
    $this->contentCategory = $contentCategory;
  }
  
  public function getContentCategory()
  {
    return $this->contentCategory;
  }
  
  public function setEffectiveContentCategory($effectiveContentCategory)
  {
    $this->effectiveContentCategory = $effectiveContentCategory;
  }
  
  public function getEffectiveContentCategory()
  {
    return $this->effectiveContentCategory;
  }
  
  public function setInventorySourceSettings(YoutubeAndPartnersInventorySourceConfig $inventorySourceSettings)
  {
    $this->inventorySourceSettings = $inventorySourceSettings;
  }
  
  public function getInventorySourceSettings()
  {
    return $this->inventorySourceSettings;
  }
  
  public function setLeadFormId($leadFormId)
  {
    $this->leadFormId = $leadFormId;
  }
  
  public function getLeadFormId()
  {
    return $this->leadFormId;
  }
  
  public function setLinkedMerchantId($linkedMerchantId)
  {
    $this->linkedMerchantId = $linkedMerchantId;
  }
  
  public function getLinkedMerchantId()
  {
    return $this->linkedMerchantId;
  }
  
  public function setRelatedVideoIds($relatedVideoIds)
  {
    $this->relatedVideoIds = $relatedVideoIds;
  }
  
  public function getRelatedVideoIds()
  {
    return $this->relatedVideoIds;
  }
  
  public function setTargetFrequency(TargetFrequency $targetFrequency)
  {
    $this->targetFrequency = $targetFrequency;
  }
  
  public function getTargetFrequency()
  {
    return $this->targetFrequency;
  }
  
  public function setThirdPartyMeasurementConfigs(ThirdPartyMeasurementConfigs $thirdPartyMeasurementConfigs)
  {
    $this->thirdPartyMeasurementConfigs = $thirdPartyMeasurementConfigs;
  }
  
  public function getThirdPartyMeasurementConfigs()
  {
    return $this->thirdPartyMeasurementConfigs;
  }
  
  public function setVideoAdInventoryControl(VideoAdInventoryControl $videoAdInventoryControl)
  {
    $this->videoAdInventoryControl = $videoAdInventoryControl;
  }
  
  public function getVideoAdInventoryControl()
  {
    return $this->videoAdInventoryControl;
  }
  
  public function setVideoAdSequenceSettings(VideoAdSequenceSettings $videoAdSequenceSettings)
  {
    $this->videoAdSequenceSettings = $videoAdSequenceSettings;
  }
  
  public function getVideoAdSequenceSettings()
  {
    return $this->videoAdSequenceSettings;
  }
  
  public function setViewFrequencyCap(FrequencyCap $viewFrequencyCap)
  {
    $this->viewFrequencyCap = $viewFrequencyCap;
  }
  
  public function getViewFrequencyCap()
  {
    return $this->viewFrequencyCap;
  }
}


class_alias(YoutubeAndPartnersSettings::class, 'Google_Service_DisplayVideo_YoutubeAndPartnersSettings');
