<?php


namespace Google\Service\PostmasterTools;

class ListTrafficStatsResponse extends \Google\Collection
{
  protected $collection_key = 'trafficStats';
  
  public $nextPageToken;
  protected $trafficStatsType = TrafficStats::class;
  protected $trafficStatsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTrafficStats($trafficStats)
  {
    $this->trafficStats = $trafficStats;
  }
  
  public function getTrafficStats()
  {
    return $this->trafficStats;
  }
}


class_alias(ListTrafficStatsResponse::class, 'Google_Service_PostmasterTools_ListTrafficStatsResponse');
