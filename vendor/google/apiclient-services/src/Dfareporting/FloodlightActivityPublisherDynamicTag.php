<?php


namespace Google\Service\Dfareporting;

class FloodlightActivityPublisherDynamicTag extends \Google\Model
{
  
  public $clickThrough;
  
  public $directorySiteId;
  protected $dynamicTagType = FloodlightActivityDynamicTag::class;
  protected $dynamicTagDataType = '';
  
  public $siteId;
  protected $siteIdDimensionValueType = DimensionValue::class;
  protected $siteIdDimensionValueDataType = '';
  
  public $viewThrough;

  
  public function setClickThrough($clickThrough)
  {
    $this->clickThrough = $clickThrough;
  }
  
  public function getClickThrough()
  {
    return $this->clickThrough;
  }
  
  public function setDirectorySiteId($directorySiteId)
  {
    $this->directorySiteId = $directorySiteId;
  }
  
  public function getDirectorySiteId()
  {
    return $this->directorySiteId;
  }
  
  public function setDynamicTag(FloodlightActivityDynamicTag $dynamicTag)
  {
    $this->dynamicTag = $dynamicTag;
  }
  
  public function getDynamicTag()
  {
    return $this->dynamicTag;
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
  
  public function setViewThrough($viewThrough)
  {
    $this->viewThrough = $viewThrough;
  }
  
  public function getViewThrough()
  {
    return $this->viewThrough;
  }
}


class_alias(FloodlightActivityPublisherDynamicTag::class, 'Google_Service_Dfareporting_FloodlightActivityPublisherDynamicTag');
