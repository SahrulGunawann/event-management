<?php


namespace Google\Service\AdMob;

class AppLinkedAppInfo extends \Google\Model
{
  
  public $appStoreId;
  
  public $displayName;

  
  public function setAppStoreId($appStoreId)
  {
    $this->appStoreId = $appStoreId;
  }
  
  public function getAppStoreId()
  {
    return $this->appStoreId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(AppLinkedAppInfo::class, 'Google_Service_AdMob_AppLinkedAppInfo');
