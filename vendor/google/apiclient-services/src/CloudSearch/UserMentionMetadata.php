<?php


namespace Google\Service\CloudSearch;

class UserMentionMetadata extends \Google\Model
{
  
  public $displayName;
  
  public $gender;
  protected $idType = UserId::class;
  protected $idDataType = '';
  protected $inviteeInfoType = InviteeInfo::class;
  protected $inviteeInfoDataType = '';
  
  public $type;
  
  public $userMentionError;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
  
  public function setId(UserId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInviteeInfo(InviteeInfo $inviteeInfo)
  {
    $this->inviteeInfo = $inviteeInfo;
  }
  
  public function getInviteeInfo()
  {
    return $this->inviteeInfo;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserMentionError($userMentionError)
  {
    $this->userMentionError = $userMentionError;
  }
  
  public function getUserMentionError()
  {
    return $this->userMentionError;
  }
}


class_alias(UserMentionMetadata::class, 'Google_Service_CloudSearch_UserMentionMetadata');
