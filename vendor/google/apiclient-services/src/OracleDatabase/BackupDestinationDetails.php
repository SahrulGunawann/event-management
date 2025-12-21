<?php


namespace Google\Service\OracleDatabase;

class BackupDestinationDetails extends \Google\Model
{
  
  public const TYPE_BACKUP_DESTINATION_TYPE_UNSPECIFIED = 'BACKUP_DESTINATION_TYPE_UNSPECIFIED';
  
  public const TYPE_NFS = 'NFS';
  
  public const TYPE_RECOVERY_APPLIANCE = 'RECOVERY_APPLIANCE';
  
  public const TYPE_OBJECT_STORE = 'OBJECT_STORE';
  
  public const TYPE_LOCAL = 'LOCAL';
  
  public const TYPE_DBRS = 'DBRS';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BackupDestinationDetails::class, 'Google_Service_OracleDatabase_BackupDestinationDetails');
