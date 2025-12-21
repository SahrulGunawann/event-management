<?php


namespace Google\Service\SecurityCommandCenter;

class Role extends \Google\Model
{
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_ROLE = 'ROLE';
  
  public const KIND_CLUSTER_ROLE = 'CLUSTER_ROLE';
  
  public $kind;
  
  public $name;
  
  public $ns;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNs($ns)
  {
    $this->ns = $ns;
  }
  
  public function getNs()
  {
    return $this->ns;
  }
}


class_alias(Role::class, 'Google_Service_SecurityCommandCenter_Role');
