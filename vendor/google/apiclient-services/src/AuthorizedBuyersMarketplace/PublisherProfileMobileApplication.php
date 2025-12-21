<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PublisherProfileMobileApplication extends \Google\Model
{
  
  public const APP_STORE_APP_STORE_TYPE_UNSPECIFIED = 'APP_STORE_TYPE_UNSPECIFIED';
  
  public const APP_STORE_APPLE_ITUNES = 'APPLE_ITUNES';
  
  public const APP_STORE_GOOGLE_PLAY = 'GOOGLE_PLAY';
  
  public const APP_STORE_ROKU = 'ROKU';
  
  public const APP_STORE_AMAZON_FIRE_TV = 'AMAZON_FIRE_TV';
  
  public const APP_STORE_PLAYSTATION = 'PLAYSTATION';
  
  public const APP_STORE_XBOX = 'XBOX';
  
  public const APP_STORE_SAMSUNG_TV = 'SAMSUNG_TV';
  
  public const APP_STORE_AMAZON = 'AMAZON';
  
  public const APP_STORE_OPPO = 'OPPO';
  
  public const APP_STORE_SAMSUNG = 'SAMSUNG';
  
  public const APP_STORE_VIVO = 'VIVO';
  
  public const APP_STORE_XIAOMI = 'XIAOMI';
  
  public const APP_STORE_LG_TV = 'LG_TV';
  
  public $appStore;
  
  public $externalAppId;
  
  public $name;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(PublisherProfileMobileApplication::class, 'Google_Service_AuthorizedBuyersMarketplace_PublisherProfileMobileApplication');
