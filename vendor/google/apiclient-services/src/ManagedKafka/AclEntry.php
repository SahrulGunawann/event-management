<?php


namespace Google\Service\ManagedKafka;

class AclEntry extends \Google\Model
{
  
  public $host;
  
  public $operation;
  
  public $permissionType;
  
  public $principal;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setPermissionType($permissionType)
  {
    $this->permissionType = $permissionType;
  }
  
  public function getPermissionType()
  {
    return $this->permissionType;
  }
  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(AclEntry::class, 'Google_Service_ManagedKafka_AclEntry');
