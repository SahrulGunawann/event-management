<?php


namespace Google\Service\Fitness;

class AggregateRequest extends \Google\Collection
{
  protected $collection_key = 'filteredDataQualityStandard';
  protected $aggregateByType = AggregateBy::class;
  protected $aggregateByDataType = 'array';
  protected $bucketByActivitySegmentType = BucketByActivity::class;
  protected $bucketByActivitySegmentDataType = '';
  protected $bucketByActivityTypeType = BucketByActivity::class;
  protected $bucketByActivityTypeDataType = '';
  protected $bucketBySessionType = BucketBySession::class;
  protected $bucketBySessionDataType = '';
  protected $bucketByTimeType = BucketByTime::class;
  protected $bucketByTimeDataType = '';
  
  public $endTimeMillis;
  
  public $filteredDataQualityStandard;
  
  public $startTimeMillis;

  
  public function setAggregateBy($aggregateBy)
  {
    $this->aggregateBy = $aggregateBy;
  }
  
  public function getAggregateBy()
  {
    return $this->aggregateBy;
  }
  
  public function setBucketByActivitySegment(BucketByActivity $bucketByActivitySegment)
  {
    $this->bucketByActivitySegment = $bucketByActivitySegment;
  }
  
  public function getBucketByActivitySegment()
  {
    return $this->bucketByActivitySegment;
  }
  
  public function setBucketByActivityType(BucketByActivity $bucketByActivityType)
  {
    $this->bucketByActivityType = $bucketByActivityType;
  }
  
  public function getBucketByActivityType()
  {
    return $this->bucketByActivityType;
  }
  
  public function setBucketBySession(BucketBySession $bucketBySession)
  {
    $this->bucketBySession = $bucketBySession;
  }
  
  public function getBucketBySession()
  {
    return $this->bucketBySession;
  }
  
  public function setBucketByTime(BucketByTime $bucketByTime)
  {
    $this->bucketByTime = $bucketByTime;
  }
  
  public function getBucketByTime()
  {
    return $this->bucketByTime;
  }
  
  public function setEndTimeMillis($endTimeMillis)
  {
    $this->endTimeMillis = $endTimeMillis;
  }
  
  public function getEndTimeMillis()
  {
    return $this->endTimeMillis;
  }
  
  public function setFilteredDataQualityStandard($filteredDataQualityStandard)
  {
    $this->filteredDataQualityStandard = $filteredDataQualityStandard;
  }
  
  public function getFilteredDataQualityStandard()
  {
    return $this->filteredDataQualityStandard;
  }
  
  public function setStartTimeMillis($startTimeMillis)
  {
    $this->startTimeMillis = $startTimeMillis;
  }
  
  public function getStartTimeMillis()
  {
    return $this->startTimeMillis;
  }
}


class_alias(AggregateRequest::class, 'Google_Service_Fitness_AggregateRequest');
