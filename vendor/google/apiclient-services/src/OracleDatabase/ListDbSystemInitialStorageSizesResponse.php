<?php


namespace Google\Service\OracleDatabase;

class ListDbSystemInitialStorageSizesResponse extends \Google\Collection
{
  protected $collection_key = 'dbSystemInitialStorageSizes';
  protected $dbSystemInitialStorageSizesType = DbSystemInitialStorageSize::class;
  protected $dbSystemInitialStorageSizesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbSystemInitialStorageSizes($dbSystemInitialStorageSizes)
  {
    $this->dbSystemInitialStorageSizes = $dbSystemInitialStorageSizes;
  }
  
  public function getDbSystemInitialStorageSizes()
  {
    return $this->dbSystemInitialStorageSizes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDbSystemInitialStorageSizesResponse::class, 'Google_Service_OracleDatabase_ListDbSystemInitialStorageSizesResponse');
