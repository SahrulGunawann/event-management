<?php


namespace Google\Service\BigtableAdmin;

class ListBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'backups';
  protected $backupsType = Backup::class;
  protected $backupsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListBackupsResponse::class, 'Google_Service_BigtableAdmin_ListBackupsResponse');
