<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1AcknowledgeViolationRequest extends \Google\Model
{
  
  public const ACKNOWLEDGE_TYPE_ACKNOWLEDGE_TYPE_UNSPECIFIED = 'ACKNOWLEDGE_TYPE_UNSPECIFIED';
  
  public const ACKNOWLEDGE_TYPE_SINGLE_VIOLATION = 'SINGLE_VIOLATION';
  
  public const ACKNOWLEDGE_TYPE_EXISTING_CHILD_RESOURCE_VIOLATIONS = 'EXISTING_CHILD_RESOURCE_VIOLATIONS';
  
  public $acknowledgeType;
  
  public $comment;
  
  public $nonCompliantOrgPolicy;

  
  public function setAcknowledgeType($acknowledgeType)
  {
    $this->acknowledgeType = $acknowledgeType;
  }
  
  public function getAcknowledgeType()
  {
    return $this->acknowledgeType;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setNonCompliantOrgPolicy($nonCompliantOrgPolicy)
  {
    $this->nonCompliantOrgPolicy = $nonCompliantOrgPolicy;
  }
  
  public function getNonCompliantOrgPolicy()
  {
    return $this->nonCompliantOrgPolicy;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1AcknowledgeViolationRequest::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1AcknowledgeViolationRequest');
