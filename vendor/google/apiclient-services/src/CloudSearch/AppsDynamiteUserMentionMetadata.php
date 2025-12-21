<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteUserMentionMetadata extends \Google\Model
{
  
  public $displayName;
  
  public $gender;
  protected $idType = AppsDynamiteUserId::class;
  protected $idDataType = '';
  protected $inviteeInfoType = AppsDynamiteInviteeInfo::class;
  protected $inviteeInfoDataType = '';
  
  public $type;

  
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
  
  public function setId(AppsDynamiteUserId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInviteeInfo(AppsDynamiteInviteeInfo $inviteeInfo)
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
}


class_alias(AppsDynamiteUserMentionMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteUserMentionMetadata');
