<?php


namespace Google\Service\CloudIAP;

class PolicyDelegationSettings extends \Google\Model
{
  
  public $iamPermission;
  
  public $iamServiceName;
  protected $policyNameType = PolicyName::class;
  protected $policyNameDataType = '';
  protected $resourceType = IapResource::class;
  protected $resourceDataType = '';

  
  public function setIamPermission($iamPermission)
  {
    $this->iamPermission = $iamPermission;
  }
  
  public function getIamPermission()
  {
    return $this->iamPermission;
  }
  
  public function setIamServiceName($iamServiceName)
  {
    $this->iamServiceName = $iamServiceName;
  }
  
  public function getIamServiceName()
  {
    return $this->iamServiceName;
  }
  
  public function setPolicyName(PolicyName $policyName)
  {
    $this->policyName = $policyName;
  }
  
  public function getPolicyName()
  {
    return $this->policyName;
  }
  
  public function setResource(IapResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(PolicyDelegationSettings::class, 'Google_Service_CloudIAP_PolicyDelegationSettings');
