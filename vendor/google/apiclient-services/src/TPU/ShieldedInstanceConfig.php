<?php


namespace Google\Service\TPU;

class ShieldedInstanceConfig extends \Google\Model
{
  
  public $enableSecureBoot;

  
  public function setEnableSecureBoot($enableSecureBoot)
  {
    $this->enableSecureBoot = $enableSecureBoot;
  }
  
  public function getEnableSecureBoot()
  {
    return $this->enableSecureBoot;
  }
}


class_alias(ShieldedInstanceConfig::class, 'Google_Service_TPU_ShieldedInstanceConfig');
