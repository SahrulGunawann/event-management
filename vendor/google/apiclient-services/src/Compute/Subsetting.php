<?php


namespace Google\Service\Compute;

class Subsetting extends \Google\Model
{
  
  public const POLICY_CONSISTENT_HASH_SUBSETTING = 'CONSISTENT_HASH_SUBSETTING';
  
  public const POLICY_NONE = 'NONE';
  
  public $policy;

  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(Subsetting::class, 'Google_Service_Compute_Subsetting');
