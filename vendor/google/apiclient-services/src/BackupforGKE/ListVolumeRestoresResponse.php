<?php


namespace Google\Service\BackupforGKE;

class ListVolumeRestoresResponse extends \Google\Collection
{
  protected $collection_key = 'volumeRestores';
  
  public $nextPageToken;
  protected $volumeRestoresType = VolumeRestore::class;
  protected $volumeRestoresDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setVolumeRestores($volumeRestores)
  {
    $this->volumeRestores = $volumeRestores;
  }
  
  public function getVolumeRestores()
  {
    return $this->volumeRestores;
  }
}


class_alias(ListVolumeRestoresResponse::class, 'Google_Service_BackupforGKE_ListVolumeRestoresResponse');
