<?php


namespace Google\Service\CloudSearch;

class GetSearchApplicationUserStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = SearchApplicationUserStats::class;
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


class_alias(GetSearchApplicationUserStatsResponse::class, 'Google_Service_CloudSearch_GetSearchApplicationUserStatsResponse');
