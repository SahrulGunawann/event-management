<?php


namespace Google\Service\Adsense;

class AdUnit extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ARCHIVED = 'ARCHIVED';
  protected $contentAdsSettingsType = ContentAdsSettings::class;
  protected $contentAdsSettingsDataType = '';
  
  public $displayName;
  
  public $name;
  
  public $reportingDimensionId;
  
  public $state;

  
  public function setContentAdsSettings(ContentAdsSettings $contentAdsSettings)
  {
    $this->contentAdsSettings = $contentAdsSettings;
  }
  
  public function getContentAdsSettings()
  {
    return $this->contentAdsSettings;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportingDimensionId($reportingDimensionId)
  {
    $this->reportingDimensionId = $reportingDimensionId;
  }
  
  public function getReportingDimensionId()
  {
    return $this->reportingDimensionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AdUnit::class, 'Google_Service_Adsense_AdUnit');
