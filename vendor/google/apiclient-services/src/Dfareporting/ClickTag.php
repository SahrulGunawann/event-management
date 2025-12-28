<?php


namespace Google\Service\Dfareporting;

class ClickTag extends \Google\Model
{
  protected $clickThroughUrlType = CreativeClickThroughUrl::class;
  protected $clickThroughUrlDataType = '';
  
  public $eventName;
  
  public $name;

  
  public function setClickThroughUrl(CreativeClickThroughUrl $clickThroughUrl)
  {
    $this->clickThroughUrl = $clickThroughUrl;
  }
  
  public function getClickThroughUrl()
  {
    return $this->clickThroughUrl;
  }
  
  public function setEventName($eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ClickTag::class, 'Google_Service_Dfareporting_ClickTag');
