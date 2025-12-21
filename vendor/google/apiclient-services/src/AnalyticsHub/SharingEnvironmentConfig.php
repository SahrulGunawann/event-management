<?php


namespace Google\Service\AnalyticsHub;

class SharingEnvironmentConfig extends \Google\Model
{
  protected $dcrExchangeConfigType = DcrExchangeConfig::class;
  protected $dcrExchangeConfigDataType = '';
  protected $defaultExchangeConfigType = DefaultExchangeConfig::class;
  protected $defaultExchangeConfigDataType = '';

  
  public function setDcrExchangeConfig(DcrExchangeConfig $dcrExchangeConfig)
  {
    $this->dcrExchangeConfig = $dcrExchangeConfig;
  }
  
  public function getDcrExchangeConfig()
  {
    return $this->dcrExchangeConfig;
  }
  
  public function setDefaultExchangeConfig(DefaultExchangeConfig $defaultExchangeConfig)
  {
    $this->defaultExchangeConfig = $defaultExchangeConfig;
  }
  
  public function getDefaultExchangeConfig()
  {
    return $this->defaultExchangeConfig;
  }
}


class_alias(SharingEnvironmentConfig::class, 'Google_Service_AnalyticsHub_SharingEnvironmentConfig');
