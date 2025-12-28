<?php


namespace Google\Service\HangoutsChat;

class MatchedUrl extends \Google\Model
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


class_alias(MatchedUrl::class, 'Google_Service_HangoutsChat_MatchedUrl');
