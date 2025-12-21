<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1OpenLink extends \Google\Model
{
  
  public const ON_CLOSE_NOTHING = 'NOTHING';
  
  public const ON_CLOSE_RELOAD = 'RELOAD';
  
  public const OPEN_AS_FULL_SIZE = 'FULL_SIZE';
  
  public const OPEN_AS_OVERLAY = 'OVERLAY';
  
  public $onClose;
  
  public $openAs;
  
  public $url;

  
  public function setOnClose($onClose)
  {
    $this->onClose = $onClose;
  }
  
  public function getOnClose()
  {
    return $this->onClose;
  }
  
  public function setOpenAs($openAs)
  {
    $this->openAs = $openAs;
  }
  
  public function getOpenAs()
  {
    return $this->openAs;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GoogleAppsCardV1OpenLink::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1OpenLink');
