<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Subject extends \Google\Model
{
  
  public const KIND_AUTH_TYPE_UNSPECIFIED = 'AUTH_TYPE_UNSPECIFIED';
  
  public const KIND_USER = 'USER';
  
  public const KIND_SERVICEACCOUNT = 'SERVICEACCOUNT';
  
  public const KIND_GROUP = 'GROUP';
  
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


class_alias(GoogleCloudSecuritycenterV2Subject::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Subject');
