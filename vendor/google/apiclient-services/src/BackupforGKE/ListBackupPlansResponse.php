<?php


namespace Google\Service\BackupforGKE;

class ListBackupPlansResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupPlansType = BackupPlan::class;
  protected $backupPlansDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupPlans($backupPlans)
  {
    $this->backupPlans = $backupPlans;
  }
  
  public function getBackupPlans()
  {
    return $this->backupPlans;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListBackupPlansResponse::class, 'Google_Service_BackupforGKE_ListBackupPlansResponse');
