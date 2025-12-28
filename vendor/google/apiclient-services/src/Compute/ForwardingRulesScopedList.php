<?php


namespace Google\Service\Compute;

class ForwardingRulesScopedList extends \Google\Collection
{
  protected $collection_key = 'forwardingRules';
  protected $forwardingRulesType = ForwardingRule::class;
  protected $forwardingRulesDataType = 'array';
  protected $warningType = ForwardingRulesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setForwardingRules($forwardingRules)
  {
    $this->forwardingRules = $forwardingRules;
  }
  
  public function getForwardingRules()
  {
    return $this->forwardingRules;
  }
  
  public function setWarning(ForwardingRulesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(ForwardingRulesScopedList::class, 'Google_Service_Compute_ForwardingRulesScopedList');
