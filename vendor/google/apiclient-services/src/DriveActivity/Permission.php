<?php


namespace Google\Service\DriveActivity;

class Permission extends \Google\Model
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_ORGANIZER = 'ORGANIZER';
  
  public const ROLE_FILE_ORGANIZER = 'FILE_ORGANIZER';
  
  public const ROLE_EDITOR = 'EDITOR';
  
  public const ROLE_COMMENTER = 'COMMENTER';
  
  public const ROLE_VIEWER = 'VIEWER';
  
  public const ROLE_PUBLISHED_VIEWER = 'PUBLISHED_VIEWER';
  
  public $allowDiscovery;
  protected $anyoneType = Anyone::class;
  protected $anyoneDataType = '';
  protected $domainType = Domain::class;
  protected $domainDataType = '';
  protected $groupType = Group::class;
  protected $groupDataType = '';
  
  public $role;
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setAllowDiscovery($allowDiscovery)
  {
    $this->allowDiscovery = $allowDiscovery;
  }
  
  public function getAllowDiscovery()
  {
    return $this->allowDiscovery;
  }
  
  public function setAnyone(Anyone $anyone)
  {
    $this->anyone = $anyone;
  }
  
  public function getAnyone()
  {
    return $this->anyone;
  }
  
  public function setDomain(Domain $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGroup(Group $group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(Permission::class, 'Google_Service_DriveActivity_Permission');
