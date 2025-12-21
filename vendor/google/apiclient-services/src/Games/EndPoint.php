<?php


namespace Google\Service\Games;

class EndPoint extends \Google\Model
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


class_alias(EndPoint::class, 'Google_Service_Games_EndPoint');
