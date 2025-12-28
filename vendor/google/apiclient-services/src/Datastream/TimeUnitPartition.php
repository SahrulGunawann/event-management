<?php


namespace Google\Service\Datastream;

class TimeUnitPartition extends \Google\Model
{
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_UNSPECIFIED = 'PARTITIONING_TIME_GRANULARITY_UNSPECIFIED';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_HOUR = 'PARTITIONING_TIME_GRANULARITY_HOUR';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_DAY = 'PARTITIONING_TIME_GRANULARITY_DAY';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_MONTH = 'PARTITIONING_TIME_GRANULARITY_MONTH';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_YEAR = 'PARTITIONING_TIME_GRANULARITY_YEAR';
  
  public $column;
  
  public $partitioningTimeGranularity;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setPartitioningTimeGranularity($partitioningTimeGranularity)
  {
    $this->partitioningTimeGranularity = $partitioningTimeGranularity;
  }
  
  public function getPartitioningTimeGranularity()
  {
    return $this->partitioningTimeGranularity;
  }
}


class_alias(TimeUnitPartition::class, 'Google_Service_Datastream_TimeUnitPartition');
