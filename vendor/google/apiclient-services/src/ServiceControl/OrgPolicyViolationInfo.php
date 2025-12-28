<?php


namespace Google\Service\ServiceControl;

class OrgPolicyViolationInfo extends \Google\Collection
{
  protected $collection_key = 'violationInfo';
  
  public $payload;
  
  public $resourceTags;
  
  public $resourceType;
  protected $violationInfoType = ViolationInfo::class;
  protected $violationInfoDataType = 'array';

  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setResourceTags($resourceTags)
  {
    $this->resourceTags = $resourceTags;
  }
  
  public function getResourceTags()
  {
    return $this->resourceTags;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setViolationInfo($violationInfo)
  {
    $this->violationInfo = $violationInfo;
  }
  
  public function getViolationInfo()
  {
    return $this->violationInfo;
  }
}


class_alias(OrgPolicyViolationInfo::class, 'Google_Service_ServiceControl_OrgPolicyViolationInfo');
