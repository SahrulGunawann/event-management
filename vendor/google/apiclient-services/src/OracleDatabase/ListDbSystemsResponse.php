<?php


namespace Google\Service\OracleDatabase;

class ListDbSystemsResponse extends \Google\Collection
{
  protected $collection_key = 'dbSystems';
  protected $dbSystemsType = DbSystem::class;
  protected $dbSystemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbSystems($dbSystems)
  {
    $this->dbSystems = $dbSystems;
  }
  
  public function getDbSystems()
  {
    return $this->dbSystems;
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


class_alias(ListDbSystemsResponse::class, 'Google_Service_OracleDatabase_ListDbSystemsResponse');
