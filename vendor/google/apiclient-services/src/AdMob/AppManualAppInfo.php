<?php


namespace Google\Service\AdMob;

class AppManualAppInfo extends \Google\Model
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


class_alias(AppManualAppInfo::class, 'Google_Service_AdMob_AppManualAppInfo');
