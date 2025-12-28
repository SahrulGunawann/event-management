<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaChangeCustomerConfigRequest extends \Google\Model
{
  protected $customerConfigType = GoogleCloudIntegrationsV1alphaCustomerConfig::class;
  protected $customerConfigDataType = '';
  
  public $updateMask;

  
  public function setCustomerConfig(GoogleCloudIntegrationsV1alphaCustomerConfig $customerConfig)
  {
    $this->customerConfig = $customerConfig;
  }
  
  public function getCustomerConfig()
  {
    return $this->customerConfig;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaChangeCustomerConfigRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaChangeCustomerConfigRequest');
