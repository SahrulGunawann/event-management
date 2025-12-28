<?php


namespace Google\Service\Compute;

class ResourcePoliciesScopedList extends \Google\Collection
{
  protected $collection_key = 'resourcePolicies';
  protected $resourcePoliciesType = ResourcePolicy::class;
  protected $resourcePoliciesDataType = 'array';
  protected $warningType = ResourcePoliciesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
  
  public function setWarning(ResourcePoliciesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(ResourcePoliciesScopedList::class, 'Google_Service_Compute_ResourcePoliciesScopedList');
