<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2Constraint extends \Google\Model
{
  
  public const CONSTRAINT_DEFAULT_CONSTRAINT_DEFAULT_UNSPECIFIED = 'CONSTRAINT_DEFAULT_UNSPECIFIED';
  
  public const CONSTRAINT_DEFAULT_ALLOW = 'ALLOW';
  
  public const CONSTRAINT_DEFAULT_DENY = 'DENY';
  protected $booleanConstraintType = GoogleCloudOrgpolicyV2ConstraintBooleanConstraint::class;
  protected $booleanConstraintDataType = '';
  
  public $constraintDefault;
  
  public $description;
  
  public $displayName;
  
  public $equivalentConstraint;
  protected $listConstraintType = GoogleCloudOrgpolicyV2ConstraintListConstraint::class;
  protected $listConstraintDataType = '';
  
  public $name;
  
  public $supportsDryRun;
  
  public $supportsSimulation;

  
  public function setBooleanConstraint(GoogleCloudOrgpolicyV2ConstraintBooleanConstraint $booleanConstraint)
  {
    $this->booleanConstraint = $booleanConstraint;
  }
  
  public function getBooleanConstraint()
  {
    return $this->booleanConstraint;
  }
  
  public function setConstraintDefault($constraintDefault)
  {
    $this->constraintDefault = $constraintDefault;
  }
  
  public function getConstraintDefault()
  {
    return $this->constraintDefault;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEquivalentConstraint($equivalentConstraint)
  {
    $this->equivalentConstraint = $equivalentConstraint;
  }
  
  public function getEquivalentConstraint()
  {
    return $this->equivalentConstraint;
  }
  
  public function setListConstraint(GoogleCloudOrgpolicyV2ConstraintListConstraint $listConstraint)
  {
    $this->listConstraint = $listConstraint;
  }
  
  public function getListConstraint()
  {
    return $this->listConstraint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSupportsDryRun($supportsDryRun)
  {
    $this->supportsDryRun = $supportsDryRun;
  }
  
  public function getSupportsDryRun()
  {
    return $this->supportsDryRun;
  }
  
  public function setSupportsSimulation($supportsSimulation)
  {
    $this->supportsSimulation = $supportsSimulation;
  }
  
  public function getSupportsSimulation()
  {
    return $this->supportsSimulation;
  }
}


class_alias(GoogleCloudOrgpolicyV2Constraint::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2Constraint');
