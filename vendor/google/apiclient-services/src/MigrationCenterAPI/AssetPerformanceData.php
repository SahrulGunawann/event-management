<?php


namespace Google\Service\MigrationCenterAPI;

class AssetPerformanceData extends \Google\Collection
{
  protected $collection_key = 'dailyResourceUsageAggregations';
  protected $dailyResourceUsageAggregationsType = DailyResourceUsageAggregation::class;
  protected $dailyResourceUsageAggregationsDataType = 'array';

  
  public function setDailyResourceUsageAggregations($dailyResourceUsageAggregations)
  {
    $this->dailyResourceUsageAggregations = $dailyResourceUsageAggregations;
  }
  
  public function getDailyResourceUsageAggregations()
  {
    return $this->dailyResourceUsageAggregations;
  }
}


class_alias(AssetPerformanceData::class, 'Google_Service_MigrationCenterAPI_AssetPerformanceData');
