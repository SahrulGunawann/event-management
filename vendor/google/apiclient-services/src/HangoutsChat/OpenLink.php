<?php


namespace Google\Service\HangoutsChat;

class OpenLink extends \Google\Model
{
  
  public $url;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(OpenLink::class, 'Google_Service_HangoutsChat_OpenLink');
