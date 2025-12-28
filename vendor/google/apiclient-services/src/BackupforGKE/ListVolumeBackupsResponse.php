<?php


namespace Google\Service\BackupforGKE;

class ListVolumeBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'volumeBackups';
  
  public $nextPageToken;
  protected $volumeBackupsType = VolumeBackup::class;
  protected $volumeBackupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setVolumeBackups($volumeBackups)
  {
    $this->volumeBackups = $volumeBackups;
  }
  
  public function getVolumeBackups()
  {
    return $this->volumeBackups;
  }
}


class_alias(ListVolumeBackupsResponse::class, 'Google_Service_BackupforGKE_ListVolumeBackupsResponse');
