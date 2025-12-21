<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigCustomerProvidedConfig extends \Google\Model
{
  
  public const CUSTOMER_TYPE_DEFAULT_CUSTOMER = 'DEFAULT_CUSTOMER';
  
  public const CUSTOMER_TYPE_GOVERNMENT_CUSTOMER = 'GOVERNMENT_CUSTOMER';
  
  public $customerType;

  
  public function setCustomerType($customerType)
  {
    $this->customerType = $customerType;
  }
  
  public function getCustomerType()
  {
    return $this->customerType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigCustomerProvidedConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigCustomerProvidedConfig');
