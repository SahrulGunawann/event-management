<?php


namespace Google\Service\SASPortalTesting;

class SasPortalSetPolicyRequest extends \Google\Model
{
  
  public $disableNotification;
  protected $policyType = SasPortalPolicy::class;
  protected $policyDataType = '';
  
  public $resource;

  
  public function setDisableNotification($disableNotification)
  {
    $this->disableNotification = $disableNotification;
  }
  
  public function getDisableNotification()
  {
    return $this->disableNotification;
  }
  
  public function setPolicy(SasPortalPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(SasPortalSetPolicyRequest::class, 'Google_Service_SASPortalTesting_SasPortalSetPolicyRequest');
