<?php


namespace Google\Service\Dns;

class ManagedZoneCloudLoggingConfig extends \Google\Model
{
  
  public $enableLogging;
  
  public $kind;

  
  public function setEnableLogging($enableLogging)
  {
    $this->enableLogging = $enableLogging;
  }
  
  public function getEnableLogging()
  {
    return $this->enableLogging;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ManagedZoneCloudLoggingConfig::class, 'Google_Service_Dns_ManagedZoneCloudLoggingConfig');
