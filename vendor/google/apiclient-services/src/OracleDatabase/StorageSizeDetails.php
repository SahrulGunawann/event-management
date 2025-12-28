<?php


namespace Google\Service\OracleDatabase;

class StorageSizeDetails extends \Google\Model
{
  
  public $dataStorageSizeInGbs;
  
  public $recoStorageSizeInGbs;

  
  public function setDataStorageSizeInGbs($dataStorageSizeInGbs)
  {
    $this->dataStorageSizeInGbs = $dataStorageSizeInGbs;
  }
  
  public function getDataStorageSizeInGbs()
  {
    return $this->dataStorageSizeInGbs;
  }
  
  public function setRecoStorageSizeInGbs($recoStorageSizeInGbs)
  {
    $this->recoStorageSizeInGbs = $recoStorageSizeInGbs;
  }
  
  public function getRecoStorageSizeInGbs()
  {
    return $this->recoStorageSizeInGbs;
  }
}


class_alias(StorageSizeDetails::class, 'Google_Service_OracleDatabase_StorageSizeDetails');
