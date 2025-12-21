<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerBackups extends \Google\Model
{
  
  public $gcsBucket;
  
  public $gcsPrefix;

  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
  
  public function setGcsPrefix($gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
}


class_alias(SqlServerBackups::class, 'Google_Service_DatabaseMigrationService_SqlServerBackups');
