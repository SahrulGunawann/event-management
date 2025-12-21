<?php


namespace Google\Service\CloudSearch;

class GetCustomerSessionStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  protected $statsType = CustomerSessionStats::class;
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


class_alias(GetCustomerSessionStatsResponse::class, 'Google_Service_CloudSearch_GetCustomerSessionStatsResponse');
