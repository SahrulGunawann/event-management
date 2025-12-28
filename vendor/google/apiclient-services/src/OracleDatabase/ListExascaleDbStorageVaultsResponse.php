<?php


namespace Google\Service\OracleDatabase;

class ListExascaleDbStorageVaultsResponse extends \Google\Collection
{
  protected $collection_key = 'exascaleDbStorageVaults';
  protected $exascaleDbStorageVaultsType = ExascaleDbStorageVault::class;
  protected $exascaleDbStorageVaultsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExascaleDbStorageVaults($exascaleDbStorageVaults)
  {
    $this->exascaleDbStorageVaults = $exascaleDbStorageVaults;
  }
  
  public function getExascaleDbStorageVaults()
  {
    return $this->exascaleDbStorageVaults;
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


class_alias(ListExascaleDbStorageVaultsResponse::class, 'Google_Service_OracleDatabase_ListExascaleDbStorageVaultsResponse');
