<?php


namespace Google\Service\FirebaseDynamicLinks;

class DynamicLinkEventStat extends \Google\Model
{
  
  public const EVENT_DYNAMIC_LINK_EVENT_UNSPECIFIED = 'DYNAMIC_LINK_EVENT_UNSPECIFIED';
  
  public const EVENT_CLICK = 'CLICK';
  
  public const EVENT_REDIRECT = 'REDIRECT';
  
  public const EVENT_APP_INSTALL = 'APP_INSTALL';
  
  public const EVENT_APP_FIRST_OPEN = 'APP_FIRST_OPEN';
  
  public const EVENT_APP_RE_OPEN = 'APP_RE_OPEN';
  
  public const PLATFORM_DYNAMIC_LINK_PLATFORM_UNSPECIFIED = 'DYNAMIC_LINK_PLATFORM_UNSPECIFIED';
  
  public const PLATFORM_ANDROID = 'ANDROID';
  
  public const PLATFORM_IOS = 'IOS';
  
  public const PLATFORM_DESKTOP = 'DESKTOP';
  
  public const PLATFORM_OTHER = 'OTHER';
  
  public $count;
  
  public $event;
  
  public $platform;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
}


class_alias(DynamicLinkEventStat::class, 'Google_Service_FirebaseDynamicLinks_DynamicLinkEventStat');
