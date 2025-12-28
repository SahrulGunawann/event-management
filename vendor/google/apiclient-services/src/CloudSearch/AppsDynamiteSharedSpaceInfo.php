<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSpaceInfo extends \Google\Model
{
  protected $avatarInfoType = AppsDynamiteSharedAvatarInfo::class;
  protected $avatarInfoDataType = '';
  
  public $avatarUrl;
  
  public $description;
  protected $groupIdType = GroupId::class;
  protected $groupIdDataType = '';
  
  public $inviterEmail;
  
  public $isExternal;
  
  public $name;
  
  public $numMembers;
  protected $segmentedMembershipCountsType = AppsDynamiteSharedSegmentedMembershipCounts::class;
  protected $segmentedMembershipCountsDataType = '';
  
  public $userMembershipState;

  
  public function setAvatarInfo(AppsDynamiteSharedAvatarInfo $avatarInfo)
  {
    $this->avatarInfo = $avatarInfo;
  }
  
  public function getAvatarInfo()
  {
    return $this->avatarInfo;
  }
  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGroupId(GroupId $groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setInviterEmail($inviterEmail)
  {
    $this->inviterEmail = $inviterEmail;
  }
  
  public function getInviterEmail()
  {
    return $this->inviterEmail;
  }
  
  public function setIsExternal($isExternal)
  {
    $this->isExternal = $isExternal;
  }
  
  public function getIsExternal()
  {
    return $this->isExternal;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumMembers($numMembers)
  {
    $this->numMembers = $numMembers;
  }
  
  public function getNumMembers()
  {
    return $this->numMembers;
  }
  
  public function setSegmentedMembershipCounts(AppsDynamiteSharedSegmentedMembershipCounts $segmentedMembershipCounts)
  {
    $this->segmentedMembershipCounts = $segmentedMembershipCounts;
  }
  
  public function getSegmentedMembershipCounts()
  {
    return $this->segmentedMembershipCounts;
  }
  
  public function setUserMembershipState($userMembershipState)
  {
    $this->userMembershipState = $userMembershipState;
  }
  
  public function getUserMembershipState()
  {
    return $this->userMembershipState;
  }
}


class_alias(AppsDynamiteSharedSpaceInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSpaceInfo');
