<?php


namespace Google\Service\ToolResults;

class SuggestionProto extends \Google\Model
{
  public const PRIORITY_unknownPriority = 'unknownPriority';
  public const PRIORITY_error = 'error';
  public const PRIORITY_warning = 'warning';
  public const PRIORITY_info = 'info';
  
  public $helpUrl;
  protected $longMessageType = SafeHtmlProto::class;
  protected $longMessageDataType = '';
  
  public $priority;
  
  public $pseudoResourceId;
  protected $regionType = RegionProto::class;
  protected $regionDataType = '';
  
  public $resourceName;
  
  public $screenId;
  
  public $secondaryPriority;
  protected $shortMessageType = SafeHtmlProto::class;
  protected $shortMessageDataType = '';
  
  public $title;

  
  public function setHelpUrl($helpUrl)
  {
    $this->helpUrl = $helpUrl;
  }
  
  public function getHelpUrl()
  {
    return $this->helpUrl;
  }
  
  public function setLongMessage(SafeHtmlProto $longMessage)
  {
    $this->longMessage = $longMessage;
  }
  
  public function getLongMessage()
  {
    return $this->longMessage;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setPseudoResourceId($pseudoResourceId)
  {
    $this->pseudoResourceId = $pseudoResourceId;
  }
  
  public function getPseudoResourceId()
  {
    return $this->pseudoResourceId;
  }
  
  public function setRegion(RegionProto $region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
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
  public function setSecondaryPriority($secondaryPriority)
  {
    $this->secondaryPriority = $secondaryPriority;
  }
  public function getSecondaryPriority()
  {
    return $this->secondaryPriority;
  }
  
  public function setShortMessage(SafeHtmlProto $shortMessage)
  {
    $this->shortMessage = $shortMessage;
  }
  
  public function getShortMessage()
  {
    return $this->shortMessage;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SuggestionProto::class, 'Google_Service_ToolResults_SuggestionProto');
