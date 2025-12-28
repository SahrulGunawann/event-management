<?php


namespace Google\Service\BackupforGKE;

class ListBackupChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupChannelsType = BackupChannel::class;
  protected $backupChannelsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupChannels($backupChannels)
  {
    $this->backupChannels = $backupChannels;
  }
  
  public function getBackupChannels()
  {
    return $this->backupChannels;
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


class_alias(ListBackupChannelsResponse::class, 'Google_Service_BackupforGKE_ListBackupChannelsResponse');
