<?php


namespace Google\Service\DisplayVideo;

class FixedBidStrategy extends \Google\Model
{
  
  public $bidAmountMicros;

  
  public function setBidAmountMicros($bidAmountMicros)
  {
    $this->bidAmountMicros = $bidAmountMicros;
  }
  
  public function getBidAmountMicros()
  {
    return $this->bidAmountMicros;
  }
}


class_alias(FixedBidStrategy::class, 'Google_Service_DisplayVideo_FixedBidStrategy');
