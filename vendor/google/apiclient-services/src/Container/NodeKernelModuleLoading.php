<?php


namespace Google\Service\Container;

class NodeKernelModuleLoading extends \Google\Model
{
  
  public const POLICY_POLICY_UNSPECIFIED = 'POLICY_UNSPECIFIED';
  
  public const POLICY_ENFORCE_SIGNED_MODULES = 'ENFORCE_SIGNED_MODULES';
  
  public const POLICY_DO_NOT_ENFORCE_SIGNED_MODULES = 'DO_NOT_ENFORCE_SIGNED_MODULES';
  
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


class_alias(NodeKernelModuleLoading::class, 'Google_Service_Container_NodeKernelModuleLoading');
