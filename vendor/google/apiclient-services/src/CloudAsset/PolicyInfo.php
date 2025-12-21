<?php


namespace Google\Service\CloudAsset;

class PolicyInfo extends \Google\Model
{
  
  public $attachedResource;
  protected $policyType = Policy::class;
  protected $policyDataType = '';

  
  public function setAttachedResource($attachedResource)
  {
    $this->attachedResource = $attachedResource;
  }
  
  public function getAttachedResource()
  {
    return $this->attachedResource;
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


class_alias(PolicyInfo::class, 'Google_Service_CloudAsset_PolicyInfo');
