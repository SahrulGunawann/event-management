<?php


namespace Google\Service\HangoutsChat;

class Membership extends \Google\Model
{
  
  public const ROLE_MEMBERSHIP_ROLE_UNSPECIFIED = 'MEMBERSHIP_ROLE_UNSPECIFIED';
  
  public const ROLE_ROLE_MEMBER = 'ROLE_MEMBER';
  
  public const ROLE_ROLE_MANAGER = 'ROLE_MANAGER';
  
  public const ROLE_ROLE_ASSISTANT_MANAGER = 'ROLE_ASSISTANT_MANAGER';
  
  public const STATE_MEMBERSHIP_STATE_UNSPECIFIED = 'MEMBERSHIP_STATE_UNSPECIFIED';
  
  public const STATE_JOINED = 'JOINED';
  
  public const STATE_INVITED = 'INVITED';
  
  public const STATE_NOT_A_MEMBER = 'NOT_A_MEMBER';
  
  public $createTime;
  
  public $deleteTime;
  protected $groupMemberType = Group::class;
  protected $groupMemberDataType = '';
  protected $memberType = User::class;
  protected $memberDataType = '';
  
  public $name;
  
  public $role;
  
  public $state;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setGroupMember(Group $groupMember)
  {
    $this->groupMember = $groupMember;
  }
  
  public function getGroupMember()
  {
    return $this->groupMember;
  }
  
  public function setMember(User $member)
  {
    $this->member = $member;
  }
  
  public function getMember()
  {
    return $this->member;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Membership::class, 'Google_Service_HangoutsChat_Membership');
