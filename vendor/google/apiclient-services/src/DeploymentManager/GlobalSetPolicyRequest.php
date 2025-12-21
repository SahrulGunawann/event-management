<?php


namespace Google\Service\DeploymentManager;

class GlobalSetPolicyRequest extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $bindingsType = Binding::class;
  protected $bindingsDataType = 'array';
  
  public $etag;
  protected $policyType = Policy::class;
  protected $policyDataType = '';
  
  public $updateMask;

  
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
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GlobalSetPolicyRequest::class, 'Google_Service_DeploymentManager_GlobalSetPolicyRequest');
