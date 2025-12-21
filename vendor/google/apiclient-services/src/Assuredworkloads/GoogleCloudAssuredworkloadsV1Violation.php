<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1Violation extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RESOLVED = 'RESOLVED';
  
  public const STATE_UNRESOLVED = 'UNRESOLVED';
  
  public const STATE_EXCEPTION = 'EXCEPTION';
  
  public const VIOLATION_TYPE_VIOLATION_TYPE_UNSPECIFIED = 'VIOLATION_TYPE_UNSPECIFIED';
  
  public const VIOLATION_TYPE_ORG_POLICY = 'ORG_POLICY';
  
  public const VIOLATION_TYPE_RESOURCE = 'RESOURCE';
  protected $collection_key = 'exceptionContexts';
  
  public $acknowledged;
  
  public $acknowledgementTime;
  
  public $associatedOrgPolicyViolationId;
  
  public $auditLogLink;
  
  public $beginTime;
  
  public $category;
  
  public $description;
  
  public $exceptionAuditLogLink;
  protected $exceptionContextsType = GoogleCloudAssuredworkloadsV1ViolationExceptionContext::class;
  protected $exceptionContextsDataType = 'array';
  
  public $name;
  
  public $nonCompliantOrgPolicy;
  
  public $orgPolicyConstraint;
  
  public $parentProjectNumber;
  protected $remediationType = GoogleCloudAssuredworkloadsV1ViolationRemediation::class;
  protected $remediationDataType = '';
  
  public $resolveTime;
  
  public $resourceName;
  
  public $resourceType;
  
  public $state;
  
  public $updateTime;
  
  public $violationType;

  
  public function setAcknowledged($acknowledged)
  {
    $this->acknowledged = $acknowledged;
  }
  
  public function getAcknowledged()
  {
    return $this->acknowledged;
  }
  
  public function setAcknowledgementTime($acknowledgementTime)
  {
    $this->acknowledgementTime = $acknowledgementTime;
  }
  
  public function getAcknowledgementTime()
  {
    return $this->acknowledgementTime;
  }
  
  public function setAssociatedOrgPolicyViolationId($associatedOrgPolicyViolationId)
  {
    $this->associatedOrgPolicyViolationId = $associatedOrgPolicyViolationId;
  }
  
  public function getAssociatedOrgPolicyViolationId()
  {
    return $this->associatedOrgPolicyViolationId;
  }
  
  public function setAuditLogLink($auditLogLink)
  {
    $this->auditLogLink = $auditLogLink;
  }
  
  public function getAuditLogLink()
  {
    return $this->auditLogLink;
  }
  
  public function setBeginTime($beginTime)
  {
    $this->beginTime = $beginTime;
  }
  
  public function getBeginTime()
  {
    return $this->beginTime;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExceptionAuditLogLink($exceptionAuditLogLink)
  {
    $this->exceptionAuditLogLink = $exceptionAuditLogLink;
  }
  
  public function getExceptionAuditLogLink()
  {
    return $this->exceptionAuditLogLink;
  }
  
  public function setExceptionContexts($exceptionContexts)
  {
    $this->exceptionContexts = $exceptionContexts;
  }
  
  public function getExceptionContexts()
  {
    return $this->exceptionContexts;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonCompliantOrgPolicy($nonCompliantOrgPolicy)
  {
    $this->nonCompliantOrgPolicy = $nonCompliantOrgPolicy;
  }
  
  public function getNonCompliantOrgPolicy()
  {
    return $this->nonCompliantOrgPolicy;
  }
  
  public function setOrgPolicyConstraint($orgPolicyConstraint)
  {
    $this->orgPolicyConstraint = $orgPolicyConstraint;
  }
  
  public function getOrgPolicyConstraint()
  {
    return $this->orgPolicyConstraint;
  }
  
  public function setParentProjectNumber($parentProjectNumber)
  {
    $this->parentProjectNumber = $parentProjectNumber;
  }
  
  public function getParentProjectNumber()
  {
    return $this->parentProjectNumber;
  }
  
  public function setRemediation(GoogleCloudAssuredworkloadsV1ViolationRemediation $remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
  
  public function setResolveTime($resolveTime)
  {
    $this->resolveTime = $resolveTime;
  }
  
  public function getResolveTime()
  {
    return $this->resolveTime;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setViolationType($violationType)
  {
    $this->violationType = $violationType;
  }
  
  public function getViolationType()
  {
    return $this->violationType;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1Violation::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1Violation');
