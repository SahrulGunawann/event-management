<?php


namespace Google\Service\Dataflow;

class GPUUtilization extends \Google\Model
{
  
  public $rate;

  public function setRate($rate)
  {
    $this->rate = $rate;
  }
  public function getRate()
  {
    return $this->rate;
  }
}


class_alias(GPUUtilization::class, 'Google_Service_Dataflow_GPUUtilization');
