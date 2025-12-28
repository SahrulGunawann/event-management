<?php


namespace Google\Service\DisplayVideo;

class FloodlightGroup extends \Google\Model
{
  
  public const WEB_TAG_TYPE_WEB_TAG_TYPE_UNSPECIFIED = 'WEB_TAG_TYPE_UNSPECIFIED';
  
  public const WEB_TAG_TYPE_WEB_TAG_TYPE_NONE = 'WEB_TAG_TYPE_NONE';
  
  public const WEB_TAG_TYPE_WEB_TAG_TYPE_IMAGE = 'WEB_TAG_TYPE_IMAGE';
  
  public const WEB_TAG_TYPE_WEB_TAG_TYPE_DYNAMIC = 'WEB_TAG_TYPE_DYNAMIC';
  protected $activeViewConfigType = ActiveViewVideoViewabilityMetricConfig::class;
  protected $activeViewConfigDataType = '';
  
  public $customVariables;
  
  public $displayName;
  
  public $floodlightGroupId;
  protected $lookbackWindowType = LookbackWindow::class;
  protected $lookbackWindowDataType = '';
  
  public $name;
  
  public $webTagType;

  
  public function setActiveViewConfig(ActiveViewVideoViewabilityMetricConfig $activeViewConfig)
  {
    $this->activeViewConfig = $activeViewConfig;
  }
  
  public function getActiveViewConfig()
  {
    return $this->activeViewConfig;
  }
  
  public function setCustomVariables($customVariables)
  {
    $this->customVariables = $customVariables;
  }
  
  public function getCustomVariables()
  {
    return $this->customVariables;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFloodlightGroupId($floodlightGroupId)
  {
    $this->floodlightGroupId = $floodlightGroupId;
  }
  
  public function getFloodlightGroupId()
  {
    return $this->floodlightGroupId;
  }
  
  public function setLookbackWindow(LookbackWindow $lookbackWindow)
  {
    $this->lookbackWindow = $lookbackWindow;
  }
  
  public function getLookbackWindow()
  {
    return $this->lookbackWindow;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWebTagType($webTagType)
  {
    $this->webTagType = $webTagType;
  }
  
  public function getWebTagType()
  {
    return $this->webTagType;
  }
}


class_alias(FloodlightGroup::class, 'Google_Service_DisplayVideo_FloodlightGroup');
