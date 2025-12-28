<?php


namespace Google\Service\SecurityPosture;

class Policy extends \Google\Collection
{
  protected $collection_key = 'complianceStandards';
  protected $complianceStandardsType = ComplianceStandard::class;
  protected $complianceStandardsDataType = 'array';
  protected $constraintType = Constraint::class;
  protected $constraintDataType = '';
  
  public $description;
  
  public $policyId;

  
  public function setComplianceStandards($complianceStandards)
  {
    $this->complianceStandards = $complianceStandards;
  }
  
  public function getComplianceStandards()
  {
    return $this->complianceStandards;
  }
  
  public function setConstraint(Constraint $constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
}


class_alias(Policy::class, 'Google_Service_SecurityPosture_Policy');
