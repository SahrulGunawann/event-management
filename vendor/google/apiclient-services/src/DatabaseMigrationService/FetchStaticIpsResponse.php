<?php


namespace Google\Service\DatabaseMigrationService;

class FetchStaticIpsResponse extends \Google\Collection
{
  protected $collection_key = 'staticIps';
  
  public $nextPageToken;
  
  public $staticIps;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStaticIps($staticIps)
  {
    $this->staticIps = $staticIps;
  }
  
  public function getStaticIps()
  {
    return $this->staticIps;
  }
}


class_alias(FetchStaticIpsResponse::class, 'Google_Service_DatabaseMigrationService_FetchStaticIpsResponse');
