<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2ListBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupsType = GoogleCloudMetastoreV2Backup::class;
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


class_alias(GoogleCloudMetastoreV2ListBackupsResponse::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2ListBackupsResponse');
