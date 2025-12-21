<?php


namespace Google\Service\OracleDatabase;

class ListDbServersResponse extends \Google\Collection
{
  protected $collection_key = 'dbServers';
  protected $dbServersType = DbServer::class;
  protected $dbServersDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbServers($dbServers)
  {
    $this->dbServers = $dbServers;
  }
  
  public function getDbServers()
  {
    return $this->dbServers;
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


class_alias(ListDbServersResponse::class, 'Google_Service_OracleDatabase_ListDbServersResponse');
