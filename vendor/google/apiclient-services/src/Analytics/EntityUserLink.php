<?php


namespace Google\Service\Analytics;

class EntityUserLink extends \Google\Model
{
  protected $entityType = EntityUserLinkEntity::class;
  protected $entityDataType = '';
  
  public $id;
  
  public $kind;
  protected $permissionsType = EntityUserLinkPermissions::class;
  protected $permissionsDataType = '';
  
  public $selfLink;
  protected $userRefType = UserRef::class;
  protected $userRefDataType = '';

  
  public function setEntity(EntityUserLinkEntity $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPermissions(EntityUserLinkPermissions $permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUserRef(UserRef $userRef)
  {
    $this->userRef = $userRef;
  }
  
  public function getUserRef()
  {
    return $this->userRef;
  }
}


class_alias(EntityUserLink::class, 'Google_Service_Analytics_EntityUserLink');
