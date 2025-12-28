<?php


namespace Google\Service\AlertCenter;

class MaliciousEntity extends \Google\Model
{
  
  public $displayName;
  protected $entityType = User::class;
  protected $entityDataType = '';
  
  public $fromHeader;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntity(User $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setFromHeader($fromHeader)
  {
    $this->fromHeader = $fromHeader;
  }
  
  public function getFromHeader()
  {
    return $this->fromHeader;
  }
}


class_alias(MaliciousEntity::class, 'Google_Service_AlertCenter_MaliciousEntity');
