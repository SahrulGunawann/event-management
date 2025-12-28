<?php


namespace Google\Service\Compute;

class GlobalOrganizationSetPolicyRequest extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $bindingsType = Binding::class;
  protected $bindingsDataType = 'array';
  
  public $etag;
  protected $policyType = Policy::class;
  protected $policyDataType = '';

  
  public function setBindings($bindings)
  {
    $this->bindings = $bindings;
  }
  
  public function getBindings()
  {
    return $this->bindings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(GlobalOrganizationSetPolicyRequest::class, 'Google_Service_Compute_GlobalOrganizationSetPolicyRequest');
