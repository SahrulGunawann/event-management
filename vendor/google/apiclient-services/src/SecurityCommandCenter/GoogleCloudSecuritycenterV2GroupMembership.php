<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2GroupMembership extends \Google\Model
{
  
  public const GROUP_TYPE_GROUP_TYPE_UNSPECIFIED = 'GROUP_TYPE_UNSPECIFIED';
  
  public const GROUP_TYPE_GROUP_TYPE_TOXIC_COMBINATION = 'GROUP_TYPE_TOXIC_COMBINATION';
  
  public const GROUP_TYPE_GROUP_TYPE_CHOKEPOINT = 'GROUP_TYPE_CHOKEPOINT';
  
  public $groupId;
  
  public $groupType;

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setGroupType($groupType)
  {
    $this->groupType = $groupType;
  }
  
  public function getGroupType()
  {
    return $this->groupType;
  }
}


class_alias(GoogleCloudSecuritycenterV2GroupMembership::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2GroupMembership');
