<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaChangeCustomerConfigResponse extends \Google\Model
{
  protected $customerConfigType = GoogleCloudIntegrationsV1alphaCustomerConfig::class;
  protected $customerConfigDataType = '';

  
  public function setCustomerConfig(GoogleCloudIntegrationsV1alphaCustomerConfig $customerConfig)
  {
    $this->customerConfig = $customerConfig;
  }
  
  public function getCustomerConfig()
  {
    return $this->customerConfig;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaChangeCustomerConfigResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaChangeCustomerConfigResponse');
