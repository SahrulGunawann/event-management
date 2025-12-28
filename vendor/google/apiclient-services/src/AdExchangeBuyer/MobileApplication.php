<?php


namespace Google\Service\AdExchangeBuyer;

class MobileApplication extends \Google\Model
{
  public $appStore;
  public $externalAppId;

  public function setAppStore($appStore)
  {
    $this->appStore = $appStore;
  }
  public function getAppStore()
  {
    return $this->appStore;
  }
  public function setExternalAppId($externalAppId)
  {
    $this->externalAppId = $externalAppId;
  }
  public function getExternalAppId()
  {
    return $this->externalAppId;
  }
}


class_alias(MobileApplication::class, 'Google_Service_AdExchangeBuyer_MobileApplication');
