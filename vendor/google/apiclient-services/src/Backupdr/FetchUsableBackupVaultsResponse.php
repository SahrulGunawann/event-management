<?php


namespace Google\Service\Backupdr;

class FetchUsableBackupVaultsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupVaultsType = BackupVault::class;
  protected $backupVaultsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupVaults($backupVaults)
  {
    $this->backupVaults = $backupVaults;
  }
  
  public function getBackupVaults()
  {
    return $this->backupVaults;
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


class_alias(FetchUsableBackupVaultsResponse::class, 'Google_Service_Backupdr_FetchUsableBackupVaultsResponse');
