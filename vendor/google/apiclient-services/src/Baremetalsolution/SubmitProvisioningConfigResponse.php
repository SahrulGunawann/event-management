<?php


namespace Google\Service\Baremetalsolution;

class SubmitProvisioningConfigResponse extends \Google\Model
{
  protected $provisioningConfigType = ProvisioningConfig::class;
  protected $provisioningConfigDataType = '';

  
  public function setProvisioningConfig(ProvisioningConfig $provisioningConfig)
  {
    $this->provisioningConfig = $provisioningConfig;
  }
  
  public function getProvisioningConfig()
  {
    return $this->provisioningConfig;
  }
}


class_alias(SubmitProvisioningConfigResponse::class, 'Google_Service_Baremetalsolution_SubmitProvisioningConfigResponse');
