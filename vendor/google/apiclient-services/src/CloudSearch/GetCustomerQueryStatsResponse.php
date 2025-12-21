<?php


namespace Google\Service\CloudSearch;

class GetCustomerQueryStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = CustomerQueryStats::class;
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


class_alias(GetCustomerQueryStatsResponse::class, 'Google_Service_CloudSearch_GetCustomerQueryStatsResponse');
