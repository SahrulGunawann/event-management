<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTriggerCriteria extends \Google\Model
{
  
  public $condition;
  protected $parametersType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $triggerCriteriaTaskImplementationClassName;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setParameters(EnterpriseCrmEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setTriggerCriteriaTaskImplementationClassName($triggerCriteriaTaskImplementationClassName)
  {
    $this->triggerCriteriaTaskImplementationClassName = $triggerCriteriaTaskImplementationClassName;
  }
  
  public function getTriggerCriteriaTaskImplementationClassName()
  {
    return $this->triggerCriteriaTaskImplementationClassName;
  }
}


class_alias(EnterpriseCrmEventbusProtoTriggerCriteria::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTriggerCriteria');
