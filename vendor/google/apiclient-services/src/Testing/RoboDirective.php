<?php


namespace Google\Service\Testing;

class RoboDirective extends \Google\Model
{
  
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_SINGLE_CLICK = 'SINGLE_CLICK';
  
  public const ACTION_TYPE_ENTER_TEXT = 'ENTER_TEXT';
  
  public const ACTION_TYPE_IGNORE = 'IGNORE';
  
  public $actionType;
  
  public $inputText;
  
  public $resourceName;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setInputText($inputText)
  {
    $this->inputText = $inputText;
  }
  
  public function getInputText()
  {
    return $this->inputText;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(RoboDirective::class, 'Google_Service_Testing_RoboDirective');
