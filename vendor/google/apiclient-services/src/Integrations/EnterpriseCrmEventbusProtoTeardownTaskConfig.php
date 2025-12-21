<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTeardownTaskConfig extends \Google\Model
{
  
  public $creatorEmail;
  
  public $name;
  protected $nextTeardownTaskType = EnterpriseCrmEventbusProtoNextTeardownTask::class;
  protected $nextTeardownTaskDataType = '';
  protected $parametersType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  protected $propertiesType = EnterpriseCrmEventbusProtoEventBusProperties::class;
  protected $propertiesDataType = '';
  
  public $teardownTaskImplementationClassName;

  
  public function setCreatorEmail($creatorEmail)
  {
    $this->creatorEmail = $creatorEmail;
  }
  
  public function getCreatorEmail()
  {
    return $this->creatorEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextTeardownTask(EnterpriseCrmEventbusProtoNextTeardownTask $nextTeardownTask)
  {
    $this->nextTeardownTask = $nextTeardownTask;
  }
  
  public function getNextTeardownTask()
  {
    return $this->nextTeardownTask;
  }
  
  public function setParameters(EnterpriseCrmEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setProperties(EnterpriseCrmEventbusProtoEventBusProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setTeardownTaskImplementationClassName($teardownTaskImplementationClassName)
  {
    $this->teardownTaskImplementationClassName = $teardownTaskImplementationClassName;
  }
  
  public function getTeardownTaskImplementationClassName()
  {
    return $this->teardownTaskImplementationClassName;
  }
}


class_alias(EnterpriseCrmEventbusProtoTeardownTaskConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTeardownTaskConfig');
