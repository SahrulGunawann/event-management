<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1OrgPolicy extends \Google\Model
{
  
  public $constraint;
  
  public $inherit;
  
  public $reset;
  
  public $resource;
  protected $ruleType = GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRule::class;
  protected $ruleDataType = '';

  
  public function setConstraint($constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setInherit($inherit)
  {
    $this->inherit = $inherit;
  }
  
  public function getInherit()
  {
    return $this->inherit;
  }
  
  public function setReset($reset)
  {
    $this->reset = $reset;
  }
  
  public function getReset()
  {
    return $this->reset;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setRule(GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1OrgPolicy::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1OrgPolicy');
