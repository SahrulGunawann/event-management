<?php


namespace Google\Service\Dns;

class ManagedZoneServiceDirectoryConfigNamespace extends \Google\Model
{
  
  public $deletionTime;
  
  public $kind;
  
  public $namespaceUrl;

  
  public function setDeletionTime($deletionTime)
  {
    $this->deletionTime = $deletionTime;
  }
  
  public function getDeletionTime()
  {
    return $this->deletionTime;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNamespaceUrl($namespaceUrl)
  {
    $this->namespaceUrl = $namespaceUrl;
  }
  
  public function getNamespaceUrl()
  {
    return $this->namespaceUrl;
  }
}


class_alias(ManagedZoneServiceDirectoryConfigNamespace::class, 'Google_Service_Dns_ManagedZoneServiceDirectoryConfigNamespace');
