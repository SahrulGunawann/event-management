<?php


namespace Google\Service\AIPlatformNotebooks;

class UpdateShieldedInstanceConfigRequest extends \Google\Model
{
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  public $shieldedInstanceConfig;

  
  public function setShieldedInstanceConfig(ShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
}


class_alias(UpdateShieldedInstanceConfigRequest::class, 'Google_Service_AIPlatformNotebooks_UpdateShieldedInstanceConfigRequest');
