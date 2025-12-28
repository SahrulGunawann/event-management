<?php


namespace Google\Service\CloudSearch;

class GetSearchApplicationQueryStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = SearchApplicationQueryStats::class;
  protected $statsDataType = 'array';
  
  public $totalQueryCount;

  
  public function setStats($stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setTotalQueryCount($totalQueryCount)
  {
    $this->totalQueryCount = $totalQueryCount;
  }
  
  public function getTotalQueryCount()
  {
    return $this->totalQueryCount;
  }
}


class_alias(GetSearchApplicationQueryStatsResponse::class, 'Google_Service_CloudSearch_GetSearchApplicationQueryStatsResponse');
