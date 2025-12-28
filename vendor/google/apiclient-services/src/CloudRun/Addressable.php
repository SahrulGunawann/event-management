<?php


namespace Google\Service\CloudRun;

class Addressable extends \Google\Model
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


class_alias(Addressable::class, 'Google_Service_CloudRun_Addressable');
