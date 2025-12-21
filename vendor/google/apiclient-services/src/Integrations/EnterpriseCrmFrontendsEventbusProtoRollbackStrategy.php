<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoRollbackStrategy extends \Google\Collection
{
  protected $collection_key = 'taskNumbersToRollback';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $rollbackTaskImplementationClassName;
  
  public $taskNumbersToRollback;

  
  public function setParameters(EnterpriseCrmFrontendsEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setRollbackTaskImplementationClassName($rollbackTaskImplementationClassName)
  {
    $this->rollbackTaskImplementationClassName = $rollbackTaskImplementationClassName;
  }
  
  public function getRollbackTaskImplementationClassName()
  {
    return $this->rollbackTaskImplementationClassName;
  }
  
  public function setTaskNumbersToRollback($taskNumbersToRollback)
  {
    $this->taskNumbersToRollback = $taskNumbersToRollback;
  }
  
  public function getTaskNumbersToRollback()
  {
    return $this->taskNumbersToRollback;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoRollbackStrategy::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoRollbackStrategy');
