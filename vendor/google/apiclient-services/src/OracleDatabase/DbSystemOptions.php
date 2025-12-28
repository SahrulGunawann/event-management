<?php


namespace Google\Service\OracleDatabase;

class DbSystemOptions extends \Google\Model
{
  
  public const STORAGE_MANAGEMENT_STORAGE_MANAGEMENT_UNSPECIFIED = 'STORAGE_MANAGEMENT_UNSPECIFIED';
  
  public const STORAGE_MANAGEMENT_ASM = 'ASM';
  
  public const STORAGE_MANAGEMENT_LVM = 'LVM';
  
  public $storageManagement;

  
  public function setStorageManagement($storageManagement)
  {
    $this->storageManagement = $storageManagement;
  }
  
  public function getStorageManagement()
  {
    return $this->storageManagement;
  }
}


class_alias(DbSystemOptions::class, 'Google_Service_OracleDatabase_DbSystemOptions');
