<?php


namespace Google\Service\CloudSearch;

class GetCustomerSearchApplicationStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  
  public $averageSearchApplicationCount;
  protected $statsType = CustomerSearchApplicationStats::class;
  protected $statsDataType = 'array';

  
  public function setAverageSearchApplicationCount($averageSearchApplicationCount)
  {
    $this->averageSearchApplicationCount = $averageSearchApplicationCount;
  }
  
  public function getAverageSearchApplicationCount()
  {
    return $this->averageSearchApplicationCount;
  }
  
  public function setStats($stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(GetCustomerSearchApplicationStatsResponse::class, 'Google_Service_CloudSearch_GetCustomerSearchApplicationStatsResponse');
