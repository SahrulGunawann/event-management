<?php


namespace Google\Service\Keep;

class Permission extends \Google\Model
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_WRITER = 'WRITER';
  
  public $deleted;
  
  public $email;
  protected $familyType = Family::class;
  protected $familyDataType = '';
  protected $groupType = Group::class;
  protected $groupDataType = '';
  
  public $name;
  
  public $role;
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFamily(Family $family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setGroup(Group $group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Permission::class, 'Google_Service_Keep_Permission');
