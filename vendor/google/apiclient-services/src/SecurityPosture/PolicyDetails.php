<?php


namespace Google\Service\SecurityPosture;

class PolicyDetails extends \Google\Collection
{
  
  public const CONSTRAINT_TYPE_CONSTRAINT_TYPE_UNSPECIFIED = 'CONSTRAINT_TYPE_UNSPECIFIED';
  
  public const CONSTRAINT_TYPE_SECURITY_HEALTH_ANALYTICS_CUSTOM_MODULE = 'SECURITY_HEALTH_ANALYTICS_CUSTOM_MODULE';
  
  public const CONSTRAINT_TYPE_ORG_POLICY_CUSTOM = 'ORG_POLICY_CUSTOM';
  
  public const CONSTRAINT_TYPE_SECURITY_HEALTH_ANALYTICS_MODULE = 'SECURITY_HEALTH_ANALYTICS_MODULE';
  
  public const CONSTRAINT_TYPE_ORG_POLICY = 'ORG_POLICY';
  
  public const CONSTRAINT_TYPE_REGO_POLICY = 'REGO_POLICY';
  protected $collection_key = 'complianceStandards';
  
  public $complianceStandards;
  
  public $constraint;
  
  public $constraintType;
  
  public $description;

  
  public function setComplianceStandards($complianceStandards)
  {
    $this->complianceStandards = $complianceStandards;
  }
  
  public function getComplianceStandards()
  {
    return $this->complianceStandards;
  }
  
  public function setConstraint($constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setConstraintType($constraintType)
  {
    $this->constraintType = $constraintType;
  }
  
  public function getConstraintType()
  {
    return $this->constraintType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(PolicyDetails::class, 'Google_Service_SecurityPosture_PolicyDetails');
