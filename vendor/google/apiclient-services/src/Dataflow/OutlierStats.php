<?php


namespace Google\Service\Dataflow;

class OutlierStats extends \Google\Model
{
  
  public $overflowCount;
  
  public $overflowMean;
  
  public $underflowCount;
  
  public $underflowMean;

  
  public function setOverflowCount($overflowCount)
  {
    $this->overflowCount = $overflowCount;
  }
  
  public function getOverflowCount()
  {
    return $this->overflowCount;
  }
  public function setOverflowMean($overflowMean)
  {
    $this->overflowMean = $overflowMean;
  }
  public function getOverflowMean()
  {
    return $this->overflowMean;
  }
  
  public function setUnderflowCount($underflowCount)
  {
    $this->underflowCount = $underflowCount;
  }
  
  public function getUnderflowCount()
  {
    return $this->underflowCount;
  }
  public function setUnderflowMean($underflowMean)
  {
    $this->underflowMean = $underflowMean;
  }
  public function getUnderflowMean()
  {
    return $this->underflowMean;
  }
}


class_alias(OutlierStats::class, 'Google_Service_Dataflow_OutlierStats');
