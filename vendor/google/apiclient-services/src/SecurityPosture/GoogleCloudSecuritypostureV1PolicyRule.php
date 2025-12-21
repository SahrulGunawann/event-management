<?php


namespace Google\Service\SecurityPosture;

class GoogleCloudSecuritypostureV1PolicyRule extends \Google\Model
{
  
  public $allowAll;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  
  public $denyAll;
  
  public $enforce;
  
  public $parameters;
  protected $resourceTypesType = ResourceTypes::class;
  protected $resourceTypesDataType = '';
  protected $valuesType = GoogleCloudSecuritypostureV1PolicyRuleStringValues::class;
  protected $valuesDataType = '';

  
  public function setAllowAll($allowAll)
  {
    $this->allowAll = $allowAll;
  }
  
  public function getAllowAll()
  {
    return $this->allowAll;
  }
  
  public function setCondition(Expr $condition)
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
  
  public function setResourceTypes(ResourceTypes $resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
  
  public function setValues(GoogleCloudSecuritypostureV1PolicyRuleStringValues $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudSecuritypostureV1PolicyRule::class, 'Google_Service_SecurityPosture_GoogleCloudSecuritypostureV1PolicyRule');
