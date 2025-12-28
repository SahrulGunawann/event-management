<?php


namespace Google\Service\Spanner;

class RestoreInfo extends \Google\Model
{
  
  public const SOURCE_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_BACKUP = 'BACKUP';
  protected $backupInfoType = BackupInfo::class;
  protected $backupInfoDataType = '';
  
  public $sourceType;

  
  public function setBackupInfo(BackupInfo $backupInfo)
  {
    $this->backupInfo = $backupInfo;
  }
  
  public function getBackupInfo()
  {
    return $this->backupInfo;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(RestoreInfo::class, 'Google_Service_Spanner_RestoreInfo');
