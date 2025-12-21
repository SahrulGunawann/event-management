<?php


namespace Google\Service\AIPlatformNotebooks;

class RuntimeShieldedInstanceConfig extends \Google\Model
{
  
  public $enableIntegrityMonitoring;
  
  public $enableSecureBoot;
  
  public $enableVtpm;

  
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
  
  public function setEnableVtpm($enableVtpm)
  {
    $this->enableVtpm = $enableVtpm;
  }
  
  public function getEnableVtpm()
  {
    return $this->enableVtpm;
  }
}


class_alias(RuntimeShieldedInstanceConfig::class, 'Google_Service_AIPlatformNotebooks_RuntimeShieldedInstanceConfig');
