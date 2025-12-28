<?php


namespace Google\Service\BigLakeService;

class ListDatabasesResponse extends \Google\Collection
{
  protected $collection_key = 'databases';
  protected $databasesType = Database::class;
  protected $databasesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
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


class_alias(ListDatabasesResponse::class, 'Google_Service_BigLakeService_ListDatabasesResponse');
