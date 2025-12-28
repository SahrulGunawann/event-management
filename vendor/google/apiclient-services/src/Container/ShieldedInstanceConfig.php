<?php


namespace Google\Service\Container;

class ShieldedInstanceConfig extends \Google\Model
{
  
  public $enableIntegrityMonitoring;
  
  public $enableSecureBoot;

  
  public function setEnableIntegrityMonitoring($enableIntegrityMonitoring)
  {
    $this->enableIntegrityMonitoring = $enableIntegrityMonitoring;
  }
  
  public function getEnableIntegrityMonitoring()
  {
    return $this->enableIntegrityMonitoring;
  }
  
  public function setEnableSecureBoot($enableSecureBoot)
  {
    $this->enableSecureBoot = $enableSecureBoot;
  }
  
  public function getEnableSecureBoot()
  {
    return $this->enableSecureBoot;
  }
}


class_alias(ShieldedInstanceConfig::class, 'Google_Service_Container_ShieldedInstanceConfig');
