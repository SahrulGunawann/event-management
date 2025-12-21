<?php


namespace Google\Service\CloudSearch;

class ContactGroupProto extends \Google\Model
{
  
  public $groupId;
  
  public $ownerGaiaId;
  
  public $requiredConsistencyTimestampUsec;

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setOwnerGaiaId($ownerGaiaId)
  {
    $this->ownerGaiaId = $ownerGaiaId;
  }
  
  public function getOwnerGaiaId()
  {
    return $this->ownerGaiaId;
  }
  
  public function setRequiredConsistencyTimestampUsec($requiredConsistencyTimestampUsec)
  {
    $this->requiredConsistencyTimestampUsec = $requiredConsistencyTimestampUsec;
  }
  
  public function getRequiredConsistencyTimestampUsec()
  {
    return $this->requiredConsistencyTimestampUsec;
  }
}


class_alias(ContactGroupProto::class, 'Google_Service_CloudSearch_ContactGroupProto');
