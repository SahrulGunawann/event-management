<?php


namespace Google\Service\Testing;

class NetworkConfigurationCatalog extends \Google\Collection
{
  protected $collection_key = 'configurations';
  protected $configurationsType = NetworkConfiguration::class;
  protected $configurationsDataType = 'array';

  
  public function setConfigurations($configurations)
  {
    $this->configurations = $configurations;
  }
  
  public function getConfigurations()
  {
    return $this->configurations;
  }
}


class_alias(NetworkConfigurationCatalog::class, 'Google_Service_Testing_NetworkConfigurationCatalog');
