<?php


namespace Google\Service\OracleDatabase;

class ListMinorVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'minorVersions';
  protected $minorVersionsType = MinorVersion::class;
  protected $minorVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMinorVersions($minorVersions)
  {
    $this->minorVersions = $minorVersions;
  }
  
  public function getMinorVersions()
  {
    return $this->minorVersions;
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


class_alias(ListMinorVersionsResponse::class, 'Google_Service_OracleDatabase_ListMinorVersionsResponse');
