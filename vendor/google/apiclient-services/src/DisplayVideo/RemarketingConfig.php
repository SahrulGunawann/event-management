<?php


namespace Google\Service\DisplayVideo;

class RemarketingConfig extends \Google\Model
{
  
  public $advertiserId;
  
  public $remarketingEnabled;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setRemarketingEnabled($remarketingEnabled)
  {
    $this->remarketingEnabled = $remarketingEnabled;
  }
  
  public function getRemarketingEnabled()
  {
    return $this->remarketingEnabled;
  }
}


class_alias(RemarketingConfig::class, 'Google_Service_DisplayVideo_RemarketingConfig');
