<?php


namespace Google\Service\AndroidPublisher;

class DeviceSpec extends \Google\Collection
{
  protected $collection_key = 'supportedLocales';
  
  public $screenDensity;
  
  public $supportedAbis;
  
  public $supportedLocales;

  
  public function setScreenDensity($screenDensity)
  {
    $this->screenDensity = $screenDensity;
  }
  
  public function getScreenDensity()
  {
    return $this->screenDensity;
  }
  
  public function setSupportedAbis($supportedAbis)
  {
    $this->supportedAbis = $supportedAbis;
  }
  
  public function getSupportedAbis()
  {
    return $this->supportedAbis;
  }
  
  public function setSupportedLocales($supportedLocales)
  {
    $this->supportedLocales = $supportedLocales;
  }
  
  public function getSupportedLocales()
  {
    return $this->supportedLocales;
  }
}


class_alias(DeviceSpec::class, 'Google_Service_AndroidPublisher_DeviceSpec');
