<?php


namespace Google\Service\Appengine;

class CpuUtilization extends \Google\Model
{
  
  public $aggregationWindowLength;
  
  public $targetUtilization;

  
  public function setAggregationWindowLength($aggregationWindowLength)
  {
    $this->aggregationWindowLength = $aggregationWindowLength;
  }
  
  public function getAggregationWindowLength()
  {
    return $this->aggregationWindowLength;
  }
  public function setTargetUtilization($targetUtilization)
  {
    $this->targetUtilization = $targetUtilization;
  }
  public function getTargetUtilization()
  {
    return $this->targetUtilization;
  }
}


class_alias(CpuUtilization::class, 'Google_Service_Appengine_CpuUtilization');
