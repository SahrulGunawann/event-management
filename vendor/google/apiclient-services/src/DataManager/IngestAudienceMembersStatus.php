<?php


namespace Google\Service\DataManager;

class IngestAudienceMembersStatus extends \Google\Model
{
  protected $mobileDataIngestionStatusType = IngestMobileDataStatus::class;
  protected $mobileDataIngestionStatusDataType = '';
  protected $pairDataIngestionStatusType = IngestPairDataStatus::class;
  protected $pairDataIngestionStatusDataType = '';
  protected $userDataIngestionStatusType = IngestUserDataStatus::class;
  protected $userDataIngestionStatusDataType = '';

  
  public function setMobileDataIngestionStatus(IngestMobileDataStatus $mobileDataIngestionStatus)
  {
    $this->mobileDataIngestionStatus = $mobileDataIngestionStatus;
  }
  
  public function getMobileDataIngestionStatus()
  {
    return $this->mobileDataIngestionStatus;
  }
  
  public function setPairDataIngestionStatus(IngestPairDataStatus $pairDataIngestionStatus)
  {
    $this->pairDataIngestionStatus = $pairDataIngestionStatus;
  }
  
  public function getPairDataIngestionStatus()
  {
    return $this->pairDataIngestionStatus;
  }
  
  public function setUserDataIngestionStatus(IngestUserDataStatus $userDataIngestionStatus)
  {
    $this->userDataIngestionStatus = $userDataIngestionStatus;
  }
  
  public function getUserDataIngestionStatus()
  {
    return $this->userDataIngestionStatus;
  }
}


class_alias(IngestAudienceMembersStatus::class, 'Google_Service_DataManager_IngestAudienceMembersStatus');
