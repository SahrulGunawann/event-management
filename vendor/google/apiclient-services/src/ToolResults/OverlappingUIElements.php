<?php


namespace Google\Service\ToolResults;

class OverlappingUIElements extends \Google\Collection
{
  protected $collection_key = 'resourceName';
  
  public $resourceName;
  
  public $screenId;

  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setScreenId($screenId)
  {
    $this->screenId = $screenId;
  }
  
  public function getScreenId()
  {
    return $this->screenId;
  }
}


class_alias(OverlappingUIElements::class, 'Google_Service_ToolResults_OverlappingUIElements');
