<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResultHistogramBucket extends \Google\Model
{
  
  public $count;
  
  public $lowerBound;
  
  public $upperBound;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  public function setLowerBound($lowerBound)
  {
    $this->lowerBound = $lowerBound;
  }
  public function getLowerBound()
  {
    return $this->lowerBound;
  }
  public function setUpperBound($upperBound)
  {
    $this->upperBound = $upperBound;
  }
  public function getUpperBound()
  {
    return $this->upperBound;
  }
}


class_alias(AggregationResultHistogramBucket::class, 'Google_Service_MigrationCenterAPI_AggregationResultHistogramBucket');
