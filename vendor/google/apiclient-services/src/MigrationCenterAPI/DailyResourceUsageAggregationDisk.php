<?php


namespace Google\Service\MigrationCenterAPI;

class DailyResourceUsageAggregationDisk extends \Google\Model
{
  protected $iopsType = DailyResourceUsageAggregationStats::class;
  protected $iopsDataType = '';
  protected $readIopsType = DailyResourceUsageAggregationStats::class;
  protected $readIopsDataType = '';
  protected $writeIopsType = DailyResourceUsageAggregationStats::class;
  protected $writeIopsDataType = '';

  
  public function setIops(DailyResourceUsageAggregationStats $iops)
  {
    $this->iops = $iops;
  }
  
  public function getIops()
  {
    return $this->iops;
  }
  
  public function setReadIops(DailyResourceUsageAggregationStats $readIops)
  {
    $this->readIops = $readIops;
  }
  
  public function getReadIops()
  {
    return $this->readIops;
  }
  
  public function setWriteIops(DailyResourceUsageAggregationStats $writeIops)
  {
    $this->writeIops = $writeIops;
  }
  
  public function getWriteIops()
  {
    return $this->writeIops;
  }
}


class_alias(DailyResourceUsageAggregationDisk::class, 'Google_Service_MigrationCenterAPI_DailyResourceUsageAggregationDisk');
