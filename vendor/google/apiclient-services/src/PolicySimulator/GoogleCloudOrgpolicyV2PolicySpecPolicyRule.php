<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudOrgpolicyV2PolicySpecPolicyRule extends \Google\Model
{
  
  public $allowAll;
  protected $conditionType = GoogleTypeExpr::class;
  protected $conditionDataType = '';
  
  public $denyAll;
  
  public $enforce;
  
  public $parameters;
  protected $valuesType = GoogleCloudOrgpolicyV2PolicySpecPolicyRuleStringValues::class;
  protected $valuesDataType = '';

  
  public function setAllowAll($allowAll)
  {
    $this->allowAll = $allowAll;
  }
  
  public function getAllowAll()
  {
    return $this->allowAll;
  }
  
  public function setCondition(GoogleTypeExpr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDenyAll($denyAll)
  {
    $this->denyAll = $denyAll;
  }
  
  public function getDenyAll()
  {
    return $this->denyAll;
  }
  
  public function setEnforce($enforce)
  {
    $this->enforce = $enforce;
  }
  
  public function getEnforce()
  {
    return $this->enforce;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setValues(GoogleCloudOrgpolicyV2PolicySpecPolicyRuleStringValues $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudOrgpolicyV2PolicySpecPolicyRule::class, 'Google_Service_PolicySimulator_GoogleCloudOrgpolicyV2PolicySpecPolicyRule');
