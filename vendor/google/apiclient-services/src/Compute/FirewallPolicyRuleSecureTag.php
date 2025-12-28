<?php


namespace Google\Service\Compute;

class FirewallPolicyRuleSecureTag extends \Google\Model
{
  public const STATE_EFFECTIVE = 'EFFECTIVE';
  public const STATE_INEFFECTIVE = 'INEFFECTIVE';
  
  public $name;
  
  public $state;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(FirewallPolicyRuleSecureTag::class, 'Google_Service_Compute_FirewallPolicyRuleSecureTag');
