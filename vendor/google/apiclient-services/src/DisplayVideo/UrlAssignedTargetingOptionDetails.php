<?php


namespace Google\Service\DisplayVideo;

class UrlAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $negative;
  
  public $url;

  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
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


class_alias(UrlAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_UrlAssignedTargetingOptionDetails');
