<?php


namespace Google\Service\DataManager;

class RemoveUserDataStatus extends \Google\Model
{
  
  public $recordCount;
  
  public $userIdentifierCount;

  
  public function setRecordCount($recordCount)
  {
    $this->recordCount = $recordCount;
  }
  
  public function getRecordCount()
  {
    return $this->recordCount;
  }
  
  public function setUserIdentifierCount($userIdentifierCount)
  {
    $this->userIdentifierCount = $userIdentifierCount;
  }
  
  public function getUserIdentifierCount()
  {
    return $this->userIdentifierCount;
  }
}


class_alias(RemoveUserDataStatus::class, 'Google_Service_DataManager_RemoveUserDataStatus');
