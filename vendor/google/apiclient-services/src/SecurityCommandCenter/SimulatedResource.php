<?php


namespace Google\Service\SecurityCommandCenter;

class SimulatedResource extends \Google\Model
{
  protected $iamPolicyDataType = Policy::class;
  protected $iamPolicyDataDataType = '';
  
  public $resourceData;
  
  public $resourceType;

  
  public function setIamPolicyData(Policy $iamPolicyData)
  {
    $this->iamPolicyData = $iamPolicyData;
  }
  
  public function getIamPolicyData()
  {
    return $this->iamPolicyData;
  }
  
  public function setResourceData($resourceData)
  {
    $this->resourceData = $resourceData;
  }
  
  public function getResourceData()
  {
    return $this->resourceData;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(SimulatedResource::class, 'Google_Service_SecurityCommandCenter_SimulatedResource');
