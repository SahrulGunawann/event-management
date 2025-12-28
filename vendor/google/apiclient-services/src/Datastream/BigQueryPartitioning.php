<?php


namespace Google\Service\Datastream;

class BigQueryPartitioning extends \Google\Model
{
  protected $ingestionTimePartitionType = IngestionTimePartition::class;
  protected $ingestionTimePartitionDataType = '';
  protected $integerRangePartitionType = IntegerRangePartition::class;
  protected $integerRangePartitionDataType = '';
  
  public $requirePartitionFilter;
  protected $timeUnitPartitionType = TimeUnitPartition::class;
  protected $timeUnitPartitionDataType = '';

  
  public function setIngestionTimePartition(IngestionTimePartition $ingestionTimePartition)
  {
    $this->ingestionTimePartition = $ingestionTimePartition;
  }
  
  public function getIngestionTimePartition()
  {
    return $this->ingestionTimePartition;
  }
  
  public function setIntegerRangePartition(IntegerRangePartition $integerRangePartition)
  {
    $this->integerRangePartition = $integerRangePartition;
  }
  
  public function getIntegerRangePartition()
  {
    return $this->integerRangePartition;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
  }
  
  public function setTimeUnitPartition(TimeUnitPartition $timeUnitPartition)
  {
    $this->timeUnitPartition = $timeUnitPartition;
  }
  
  public function getTimeUnitPartition()
  {
    return $this->timeUnitPartition;
  }
}


class_alias(BigQueryPartitioning::class, 'Google_Service_Datastream_BigQueryPartitioning');
