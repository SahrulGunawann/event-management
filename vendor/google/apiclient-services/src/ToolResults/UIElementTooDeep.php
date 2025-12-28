<?php


namespace Google\Service\ToolResults;

class UIElementTooDeep extends \Google\Model
{
  
  public $depth;
  
  public $screenId;
  
  public $screenStateId;

  
  public function setDepth($depth)
  {
    $this->depth = $depth;
  }
  
  public function getDepth()
  {
    return $this->depth;
  }
  
  public function setScreenId($screenId)
  {
    $this->screenId = $screenId;
  }
  
  public function getScreenId()
  {
    return $this->screenId;
  }
  
  public function setScreenStateId($screenStateId)
  {
    $this->screenStateId = $screenStateId;
  }
  
  public function getScreenStateId()
  {
    return $this->screenStateId;
  }
}


class_alias(UIElementTooDeep::class, 'Google_Service_ToolResults_UIElementTooDeep');
