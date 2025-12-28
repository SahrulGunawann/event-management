<?php


namespace Google\Service\DisplayVideo;

class DisplayVideoSourceAd extends \Google\Model
{
  
  public $creativeId;

  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
}


class_alias(DisplayVideoSourceAd::class, 'Google_Service_DisplayVideo_DisplayVideoSourceAd');
