<?php


namespace Google\Service\OracleDatabase;

class ListPluggableDatabasesResponse extends \Google\Collection
{
  protected $collection_key = 'pluggableDatabases';
  
  public $nextPageToken;
  protected $pluggableDatabasesType = PluggableDatabase::class;
  protected $pluggableDatabasesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPluggableDatabases($pluggableDatabases)
  {
    $this->pluggableDatabases = $pluggableDatabases;
  }
  
  public function getPluggableDatabases()
  {
    return $this->pluggableDatabases;
  }
}


class_alias(ListPluggableDatabasesResponse::class, 'Google_Service_OracleDatabase_ListPluggableDatabasesResponse');
