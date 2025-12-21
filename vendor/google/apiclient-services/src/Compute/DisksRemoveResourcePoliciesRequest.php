<?php


namespace Google\Service\Compute;

class DisksRemoveResourcePoliciesRequest extends \Google\Collection
{
  protected $collection_key = 'resourcePolicies';
  
  public $resourcePolicies;

  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
}


class_alias(DisksRemoveResourcePoliciesRequest::class, 'Google_Service_Compute_DisksRemoveResourcePoliciesRequest');
