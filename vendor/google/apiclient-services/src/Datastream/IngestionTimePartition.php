<?php


namespace Google\Service\Datastream;

class IngestionTimePartition extends \Google\Model
{
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_UNSPECIFIED = 'PARTITIONING_TIME_GRANULARITY_UNSPECIFIED';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_HOUR = 'PARTITIONING_TIME_GRANULARITY_HOUR';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_DAY = 'PARTITIONING_TIME_GRANULARITY_DAY';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_MONTH = 'PARTITIONING_TIME_GRANULARITY_MONTH';
  
  public const PARTITIONING_TIME_GRANULARITY_PARTITIONING_TIME_GRANULARITY_YEAR = 'PARTITIONING_TIME_GRANULARITY_YEAR';
  
  public $partitioningTimeGranularity;

  
  public function setPartitioningTimeGranularity($partitioningTimeGranularity)
  {
    $this->partitioningTimeGranularity = $partitioningTimeGranularity;
  }
  
  public function getPartitioningTimeGranularity()
  {
    return $this->partitioningTimeGranularity;
  }
}


class_alias(IngestionTimePartition::class, 'Google_Service_Datastream_IngestionTimePartition');
