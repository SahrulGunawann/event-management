<?php


namespace Google\Service\NetAppFiles;

class ListBackupPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupPoliciesType = BackupPolicy::class;
  protected $backupPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupPolicies($backupPolicies)
  {
    $this->backupPolicies = $backupPolicies;
  }
  
  public function getBackupPolicies()
  {
    return $this->backupPolicies;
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


class_alias(ListBackupPoliciesResponse::class, 'Google_Service_NetAppFiles_ListBackupPoliciesResponse');
