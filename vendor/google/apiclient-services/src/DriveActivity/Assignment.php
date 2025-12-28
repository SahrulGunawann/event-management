<?php


namespace Google\Service\DriveActivity;

class Assignment extends \Google\Model
{
  
  public const SUBTYPE_SUBTYPE_UNSPECIFIED = 'SUBTYPE_UNSPECIFIED';
  
  public const SUBTYPE_ADDED = 'ADDED';
  
  public const SUBTYPE_DELETED = 'DELETED';
  
  public const SUBTYPE_REPLY_ADDED = 'REPLY_ADDED';
  
  public const SUBTYPE_REPLY_DELETED = 'REPLY_DELETED';
  
  public const SUBTYPE_RESOLVED = 'RESOLVED';
  
  public const SUBTYPE_REOPENED = 'REOPENED';
  
  public const SUBTYPE_REASSIGNED = 'REASSIGNED';
  protected $assignedUserType = User::class;
  protected $assignedUserDataType = '';
  
  public $subtype;

  
  public function setAssignedUser(User $assignedUser)
  {
    $this->assignedUser = $assignedUser;
  }
  
  public function getAssignedUser()
  {
    return $this->assignedUser;
  }
  
  public function setSubtype($subtype)
  {
    $this->subtype = $subtype;
  }
  
  public function getSubtype()
  {
    return $this->subtype;
  }
}


class_alias(Assignment::class, 'Google_Service_DriveActivity_Assignment');
