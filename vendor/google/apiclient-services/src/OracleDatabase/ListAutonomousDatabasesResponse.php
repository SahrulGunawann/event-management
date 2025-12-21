<?php


namespace Google\Service\OracleDatabase;

class ListAutonomousDatabasesResponse extends \Google\Collection
{
  protected $collection_key = 'autonomousDatabases';
  protected $autonomousDatabasesType = AutonomousDatabase::class;
  protected $autonomousDatabasesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAutonomousDatabases($autonomousDatabases)
  {
    $this->autonomousDatabases = $autonomousDatabases;
  }
  
  public function getAutonomousDatabases()
  {
    return $this->autonomousDatabases;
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


class_alias(ListAutonomousDatabasesResponse::class, 'Google_Service_OracleDatabase_ListAutonomousDatabasesResponse');
