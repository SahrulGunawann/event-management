<?php


namespace Google\Service\OracleDatabase;

class DbSystemInitialStorageSizeProperties extends \Google\Collection
{
  
  public const SHAPE_TYPE_SHAPE_TYPE_UNSPECIFIED = 'SHAPE_TYPE_UNSPECIFIED';
  
  public const SHAPE_TYPE_STANDARD_X86 = 'STANDARD_X86';
  
  public const STORAGE_MANAGEMENT_STORAGE_MANAGEMENT_UNSPECIFIED = 'STORAGE_MANAGEMENT_UNSPECIFIED';
  
  public const STORAGE_MANAGEMENT_ASM = 'ASM';
  
  public const STORAGE_MANAGEMENT_LVM = 'LVM';
  protected $collection_key = 'storageSizeDetails';
  protected $launchFromBackupStorageSizeDetailsType = StorageSizeDetails::class;
  protected $launchFromBackupStorageSizeDetailsDataType = 'array';
  
  public $shapeType;
  
  public $storageManagement;
  protected $storageSizeDetailsType = StorageSizeDetails::class;
  protected $storageSizeDetailsDataType = 'array';

  
  public function setLaunchFromBackupStorageSizeDetails($launchFromBackupStorageSizeDetails)
  {
    $this->launchFromBackupStorageSizeDetails = $launchFromBackupStorageSizeDetails;
  }
  
  public function getLaunchFromBackupStorageSizeDetails()
  {
    return $this->launchFromBackupStorageSizeDetails;
  }
  
  public function setShapeType($shapeType)
  {
    $this->shapeType = $shapeType;
  }
  
  public function getShapeType()
  {
    return $this->shapeType;
  }
  
  public function setStorageManagement($storageManagement)
  {
    $this->storageManagement = $storageManagement;
  }
  
  public function getStorageManagement()
  {
    return $this->storageManagement;
  }
  
  public function setStorageSizeDetails($storageSizeDetails)
  {
    $this->storageSizeDetails = $storageSizeDetails;
  }
  
  public function getStorageSizeDetails()
  {
    return $this->storageSizeDetails;
  }
}


class_alias(DbSystemInitialStorageSizeProperties::class, 'Google_Service_OracleDatabase_DbSystemInitialStorageSizeProperties');
