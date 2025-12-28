<?php


namespace Google\Service\CloudRedis;

class ExportBackupRequest extends \Google\Model
{
  
  public $gcsBucket;

  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
}


class_alias(ExportBackupRequest::class, 'Google_Service_CloudRedis_ExportBackupRequest');
