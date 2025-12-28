<?php


namespace Google\Service\Compute;

class InterconnectRemoteLocationConstraintsSubnetLengthRange extends \Google\Model
{
  
  public $max;
  
  public $min;

  
  public function setMax($max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(InterconnectRemoteLocationConstraintsSubnetLengthRange::class, 'Google_Service_Compute_InterconnectRemoteLocationConstraintsSubnetLengthRange');
