<?php


namespace Google\Service\Compute;

class SecurityPoliciesScopedList extends \Google\Collection
{
  protected $collection_key = 'securityPolicies';
  protected $securityPoliciesType = SecurityPolicy::class;
  protected $securityPoliciesDataType = 'array';
  protected $warningType = SecurityPoliciesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setSecurityPolicies($securityPolicies)
  {
    $this->securityPolicies = $securityPolicies;
  }
  
  public function getSecurityPolicies()
  {
    return $this->securityPolicies;
  }
  
  public function setWarning(SecurityPoliciesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(SecurityPoliciesScopedList::class, 'Google_Service_Compute_SecurityPoliciesScopedList');
