<?php


namespace Google\Service\Backupdr;

class FetchBackupPlanAssociationsForResourceTypeResponse extends \Google\Collection
{
  protected $collection_key = 'backupPlanAssociations';
  protected $backupPlanAssociationsType = BackupPlanAssociation::class;
  protected $backupPlanAssociationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBackupPlanAssociations($backupPlanAssociations)
  {
    $this->backupPlanAssociations = $backupPlanAssociations;
  }
  
  public function getBackupPlanAssociations()
  {
    return $this->backupPlanAssociations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(FetchBackupPlanAssociationsForResourceTypeResponse::class, 'Google_Service_Backupdr_FetchBackupPlanAssociationsForResourceTypeResponse');
