<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleRateLimitOptionsThreshold extends \Google\Model
{
  
  public $count;
  
  public $intervalSec;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setIntervalSec($intervalSec)
  {
    $this->intervalSec = $intervalSec;
  }
  
  public function getIntervalSec()
  {
    return $this->intervalSec;
  }
}


class_alias(SecurityPolicyRuleRateLimitOptionsThreshold::class, 'Google_Service_Compute_SecurityPolicyRuleRateLimitOptionsThreshold');
