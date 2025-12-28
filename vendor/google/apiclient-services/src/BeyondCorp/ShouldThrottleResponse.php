<?php


namespace Google\Service\BeyondCorp;

class ShouldThrottleResponse extends \Google\Model
{
  
  public $shouldThrottle;

  
  public function setShouldThrottle($shouldThrottle)
  {
    $this->shouldThrottle = $shouldThrottle;
  }
  
  public function getShouldThrottle()
  {
    return $this->shouldThrottle;
  }
}


class_alias(ShouldThrottleResponse::class, 'Google_Service_BeyondCorp_ShouldThrottleResponse');
