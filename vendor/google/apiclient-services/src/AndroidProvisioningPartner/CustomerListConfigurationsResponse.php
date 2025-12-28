<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerListConfigurationsResponse extends \Google\Collection
{
  protected $collection_key = 'configurations';
  protected $configurationsType = Configuration::class;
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


class_alias(CustomerListConfigurationsResponse::class, 'Google_Service_AndroidProvisioningPartner_CustomerListConfigurationsResponse');
