<?php


namespace Google\Service\OracleDatabase;

class ListDbVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'dbVersions';
  protected $dbVersionsType = DbVersion::class;
  protected $dbVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbVersions($dbVersions)
  {
    $this->dbVersions = $dbVersions;
  }
  
  public function getDbVersions()
  {
    return $this->dbVersions;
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


class_alias(ListDbVersionsResponse::class, 'Google_Service_OracleDatabase_ListDbVersionsResponse');
