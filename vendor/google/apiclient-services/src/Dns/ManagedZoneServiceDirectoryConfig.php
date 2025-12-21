<?php


namespace Google\Service\Dns;

class ManagedZoneServiceDirectoryConfig extends \Google\Model
{
  
  public $kind;
  protected $namespaceType = ManagedZoneServiceDirectoryConfigNamespace::class;
  protected $namespaceDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNamespace(ManagedZoneServiceDirectoryConfigNamespace $namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
}


class_alias(ManagedZoneServiceDirectoryConfig::class, 'Google_Service_Dns_ManagedZoneServiceDirectoryConfig');
