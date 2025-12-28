<?php


namespace Google\Service\Backupdr;

class BackupLocation extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ZONAL = 'ZONAL';
  
  public const TYPE_REGIONAL = 'REGIONAL';
  
  public const TYPE_MULTI_REGIONAL = 'MULTI_REGIONAL';
  
  public $locationId;
  
  public $type;

  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BackupLocation::class, 'Google_Service_Backupdr_BackupLocation');
