<?php


namespace Google\Service\DatabaseMigrationService;

class ApplyHash extends \Google\Model
{
  protected $uuidFromBytesType = DatamigrationEmpty::class;
  protected $uuidFromBytesDataType = '';

  
  public function setUuidFromBytes(DatamigrationEmpty $uuidFromBytes)
  {
    $this->uuidFromBytes = $uuidFromBytes;
  }
  
  public function getUuidFromBytes()
  {
    return $this->uuidFromBytes;
  }
}


class_alias(ApplyHash::class, 'Google_Service_DatabaseMigrationService_ApplyHash');
