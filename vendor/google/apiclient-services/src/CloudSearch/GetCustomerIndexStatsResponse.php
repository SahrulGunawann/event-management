<?php


namespace Google\Service\CloudSearch;

class GetCustomerIndexStatsResponse extends \Google\Collection
{
  protected $collection_key = 'stats';
  
  public $averageIndexedItemCount;
  protected $statsType = CustomerIndexStats::class;
  protected $statsDataType = 'array';

  
  public function setAverageIndexedItemCount($averageIndexedItemCount)
  {
    $this->averageIndexedItemCount = $averageIndexedItemCount;
  }
  
  public function getAverageIndexedItemCount()
  {
    return $this->averageIndexedItemCount;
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


class_alias(GetCustomerIndexStatsResponse::class, 'Google_Service_CloudSearch_GetCustomerIndexStatsResponse');
