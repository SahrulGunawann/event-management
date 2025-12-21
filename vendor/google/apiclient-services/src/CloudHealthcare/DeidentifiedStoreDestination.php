<?php


namespace Google\Service\CloudHealthcare;

class DeidentifiedStoreDestination extends \Google\Model
{
  protected $configType = DeidentifyConfig::class;
  protected $configDataType = '';
  
  public $store;

  
  public function setConfig(DeidentifyConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setStore($store)
  {
    $this->store = $store;
  }
  
  public function getStore()
  {
    return $this->store;
  }
}


class_alias(DeidentifiedStoreDestination::class, 'Google_Service_CloudHealthcare_DeidentifiedStoreDestination');
