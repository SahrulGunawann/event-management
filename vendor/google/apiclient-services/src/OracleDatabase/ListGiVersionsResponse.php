<?php


namespace Google\Service\OracleDatabase;

class ListGiVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'giVersions';
  protected $giVersionsType = GiVersion::class;
  protected $giVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGiVersions($giVersions)
  {
    $this->giVersions = $giVersions;
  }
  
  public function getGiVersions()
  {
    return $this->giVersions;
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


class_alias(ListGiVersionsResponse::class, 'Google_Service_OracleDatabase_ListGiVersionsResponse');
