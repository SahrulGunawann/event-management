<?php


namespace Google\Service\CloudRedis;

class ListBackupCollectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupCollectionsType = BackupCollection::class;
  protected $backupCollectionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupCollections($backupCollections)
  {
    $this->backupCollections = $backupCollections;
  }
  
  public function getBackupCollections()
  {
    return $this->backupCollections;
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


class_alias(ListBackupCollectionsResponse::class, 'Google_Service_CloudRedis_ListBackupCollectionsResponse');
