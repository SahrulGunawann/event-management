<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class ListBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupsType = Backup::class;
  protected $backupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackups($backups)
  {
    $this->backups = $backups;
  }
  
  public function getBackups()
  {
    return $this->backups;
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


class_alias(ListBackupsResponse::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_ListBackupsResponse');
