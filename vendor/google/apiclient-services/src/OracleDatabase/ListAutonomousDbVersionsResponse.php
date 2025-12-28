<?php


namespace Google\Service\OracleDatabase;

class ListAutonomousDbVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'autonomousDbVersions';
  protected $autonomousDbVersionsType = AutonomousDbVersion::class;
  protected $autonomousDbVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAutonomousDbVersions($autonomousDbVersions)
  {
    $this->autonomousDbVersions = $autonomousDbVersions;
  }
  
  public function getAutonomousDbVersions()
  {
    return $this->autonomousDbVersions;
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


class_alias(ListAutonomousDbVersionsResponse::class, 'Google_Service_OracleDatabase_ListAutonomousDbVersionsResponse');
