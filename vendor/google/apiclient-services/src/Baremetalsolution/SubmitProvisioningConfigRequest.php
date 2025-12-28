<?php


namespace Google\Service\Baremetalsolution;

class SubmitProvisioningConfigRequest extends \Google\Model
{
  
  public $email;
  protected $provisioningConfigType = ProvisioningConfig::class;
  protected $provisioningConfigDataType = '';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setProvisioningConfig(ProvisioningConfig $provisioningConfig)
  {
    $this->provisioningConfig = $provisioningConfig;
  }
  
  public function getProvisioningConfig()
  {
    return $this->provisioningConfig;
  }
}


class_alias(SubmitProvisioningConfigRequest::class, 'Google_Service_Baremetalsolution_SubmitProvisioningConfigRequest');
