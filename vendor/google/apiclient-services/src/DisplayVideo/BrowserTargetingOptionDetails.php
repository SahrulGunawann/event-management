<?php


namespace Google\Service\DisplayVideo;

class BrowserTargetingOptionDetails extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(BrowserTargetingOptionDetails::class, 'Google_Service_DisplayVideo_BrowserTargetingOptionDetails');
