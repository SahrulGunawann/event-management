<?php


namespace Google\Service\MigrationCenterAPI;

class DailyResourceUsageAggregationCPU extends \Google\Model
{
  protected $utilizationPercentageType = DailyResourceUsageAggregationStats::class;
  protected $utilizationPercentageDataType = '';

  
  public function setUtilizationPercentage(DailyResourceUsageAggregationStats $utilizationPercentage)
  {
    $this->utilizationPercentage = $utilizationPercentage;
  }
  
  public function getUtilizationPercentage()
  {
    return $this->utilizationPercentage;
  }
}


class_alias(DailyResourceUsageAggregationCPU::class, 'Google_Service_MigrationCenterAPI_DailyResourceUsageAggregationCPU');
