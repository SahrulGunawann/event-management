<?php


namespace Google\Service\CloudSearch;

class GetCustomerUserStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = CustomerUserStats::class;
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


class_alias(GetCustomerUserStatsResponse::class, 'Google_Service_CloudSearch_GetCustomerUserStatsResponse');
