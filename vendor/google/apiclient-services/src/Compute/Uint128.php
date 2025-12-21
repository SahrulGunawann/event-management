<?php


namespace Google\Service\Compute;

class Uint128 extends \Google\Model
{
  
  public $high;
  
  public $low;

  
  public function setHigh($high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setLow($low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
}


class_alias(Uint128::class, 'Google_Service_Compute_Uint128');
