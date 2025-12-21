<?php


namespace Google\Service\DataManager;

class RemoveAudienceMembersStatus extends \Google\Model
{
  protected $mobileDataRemovalStatusType = RemoveMobileDataStatus::class;
  protected $mobileDataRemovalStatusDataType = '';
  protected $pairDataRemovalStatusType = RemovePairDataStatus::class;
  protected $pairDataRemovalStatusDataType = '';
  protected $userDataRemovalStatusType = RemoveUserDataStatus::class;
  protected $userDataRemovalStatusDataType = '';

  
  public function setMobileDataRemovalStatus(RemoveMobileDataStatus $mobileDataRemovalStatus)
  {
    $this->mobileDataRemovalStatus = $mobileDataRemovalStatus;
  }
  
  public function getMobileDataRemovalStatus()
  {
    return $this->mobileDataRemovalStatus;
  }
  
  public function setPairDataRemovalStatus(RemovePairDataStatus $pairDataRemovalStatus)
  {
    $this->pairDataRemovalStatus = $pairDataRemovalStatus;
  }
  
  public function getPairDataRemovalStatus()
  {
    return $this->pairDataRemovalStatus;
  }
  
  public function setUserDataRemovalStatus(RemoveUserDataStatus $userDataRemovalStatus)
  {
    $this->userDataRemovalStatus = $userDataRemovalStatus;
  }
  
  public function getUserDataRemovalStatus()
  {
    return $this->userDataRemovalStatus;
  }
}


class_alias(RemoveAudienceMembersStatus::class, 'Google_Service_DataManager_RemoveAudienceMembersStatus');
