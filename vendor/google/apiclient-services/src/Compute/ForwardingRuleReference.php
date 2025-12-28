<?php


namespace Google\Service\Compute;

class ForwardingRuleReference extends \Google\Model
{
  
  public $forwardingRule;

  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
}


class_alias(ForwardingRuleReference::class, 'Google_Service_Compute_ForwardingRuleReference');
