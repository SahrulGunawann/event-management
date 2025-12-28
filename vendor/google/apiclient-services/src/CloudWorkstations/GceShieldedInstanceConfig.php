<?php


namespace Google\Service\CloudWorkstations;

class GceShieldedInstanceConfig extends \Google\Model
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


class_alias(GceShieldedInstanceConfig::class, 'Google_Service_CloudWorkstations_GceShieldedInstanceConfig');
