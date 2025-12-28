<?php


namespace Google\Service\Dns;

class ManagedZoneReverseLookupConfig extends \Google\Model
{
  
  public $kind;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ManagedZoneReverseLookupConfig::class, 'Google_Service_Dns_ManagedZoneReverseLookupConfig');
