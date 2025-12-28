<?php


namespace Google\Service\CloudRedis;

class GcsBackupSource extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $uris;

  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(GcsBackupSource::class, 'Google_Service_CloudRedis_GcsBackupSource');
