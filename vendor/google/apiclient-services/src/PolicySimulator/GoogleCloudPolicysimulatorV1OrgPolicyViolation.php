<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1OrgPolicyViolation extends \Google\Model
{
  protected $customConstraintType = GoogleCloudOrgpolicyV2CustomConstraint::class;
  protected $customConstraintDataType = '';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $name;
  protected $resourceType = GoogleCloudPolicysimulatorV1ResourceContext::class;
  protected $resourceDataType = '';

  
  public function setCustomConstraint(GoogleCloudOrgpolicyV2CustomConstraint $customConstraint)
  {
    $this->customConstraint = $customConstraint;
  }
  
  public function getCustomConstraint()
  {
    return $this->customConstraint;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResource(GoogleCloudPolicysimulatorV1ResourceContext $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudPolicysimulatorV1OrgPolicyViolation::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1OrgPolicyViolation');
