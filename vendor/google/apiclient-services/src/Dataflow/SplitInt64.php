<?php


namespace Google\Service\Dataflow;

class SplitInt64 extends \Google\Model
{
  
  public $highBits;
  
  public $lowBits;

  
  public function setHighBits($highBits)
  {
    $this->highBits = $highBits;
  }
  
  public function getHighBits()
  {
    return $this->highBits;
  }
  
  public function setLowBits($lowBits)
  {
    $this->lowBits = $lowBits;
  }
  
  public function getLowBits()
  {
    return $this->lowBits;
  }
}


class_alias(SplitInt64::class, 'Google_Service_Dataflow_SplitInt64');
