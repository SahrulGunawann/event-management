<?php


namespace Google\Service\Networkconnectivity;

class MulticloudDataTransferSupportedService extends \Google\Collection
{
  protected $collection_key = 'serviceConfigs';
  
  public $name;
  protected $serviceConfigsType = ServiceConfig::class;
  protected $serviceConfigsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceConfigs($serviceConfigs)
  {
    $this->serviceConfigs = $serviceConfigs;
  }
  
  public function getServiceConfigs()
  {
    return $this->serviceConfigs;
  }
}


class_alias(MulticloudDataTransferSupportedService::class, 'Google_Service_Networkconnectivity_MulticloudDataTransferSupportedService');
