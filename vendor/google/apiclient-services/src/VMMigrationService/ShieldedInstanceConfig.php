<?php


namespace Google\Service\VMMigrationService;

class ShieldedInstanceConfig extends \Google\Model
{
  
  public const SECURE_BOOT_SECURE_BOOT_UNSPECIFIED = 'SECURE_BOOT_UNSPECIFIED';
  
  public const SECURE_BOOT_TRUE = 'TRUE';
  
  public const SECURE_BOOT_FALSE = 'FALSE';
  
  public $enableIntegrityMonitoring;
  
  public $enableVtpm;
  
  public $secureBoot;

  
  public function setEnableIntegrityMonitoring($enableIntegrityMonitoring)
  {
    $this->enableIntegrityMonitoring = $enableIntegrityMonitoring;
  }
  
  public function getEnableIntegrityMonitoring()
  {
    return $this->enableIntegrityMonitoring;
  }
  
  public function setEnableVtpm($enableVtpm)
  {
    $this->enableVtpm = $enableVtpm;
  }
  
  public function getEnableVtpm()
  {
    return $this->enableVtpm;
  }
  
  public function setSecureBoot($secureBoot)
  {
    $this->secureBoot = $secureBoot;
  }
  
  public function getSecureBoot()
  {
    return $this->secureBoot;
  }
}


class_alias(ShieldedInstanceConfig::class, 'Google_Service_VMMigrationService_ShieldedInstanceConfig');
