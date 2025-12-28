<?php


namespace Google\Service\CloudSearch;

class GetSearchApplicationSessionStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = SearchApplicationSessionStats::class;
  protected $statsDataType = 'array';

  
  public function setStats($stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(GetSearchApplicationSessionStatsResponse::class, 'Google_Service_CloudSearch_GetSearchApplicationSessionStatsResponse');
