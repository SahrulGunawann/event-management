<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoTriggerConfig extends \Google\Collection
{
  
  public const NEXT_TASKS_EXECUTION_POLICY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const NEXT_TASKS_EXECUTION_POLICY_RUN_ALL_MATCH = 'RUN_ALL_MATCH';
  
  public const NEXT_TASKS_EXECUTION_POLICY_RUN_FIRST_MATCH = 'RUN_FIRST_MATCH';
  public const TRIGGER_TYPE_UNKNOWN = 'UNKNOWN';
  public const TRIGGER_TYPE_CLOUD_PUBSUB = 'CLOUD_PUBSUB';
  public const TRIGGER_TYPE_GOOPS = 'GOOPS';
  public const TRIGGER_TYPE_SFDC_SYNC = 'SFDC_SYNC';
  public const TRIGGER_TYPE_CRON = 'CRON';
  public const TRIGGER_TYPE_API = 'API';
  public const TRIGGER_TYPE_MANIFOLD_TRIGGER = 'MANIFOLD_TRIGGER';
  public const TRIGGER_TYPE_DATALAYER_DATA_CHANGE = 'DATALAYER_DATA_CHANGE';
  public const TRIGGER_TYPE_SFDC_CHANNEL = 'SFDC_CHANNEL';
  public const TRIGGER_TYPE_CLOUD_PUBSUB_EXTERNAL = 'CLOUD_PUBSUB_EXTERNAL';
  public const TRIGGER_TYPE_SFDC_CDC_CHANNEL = 'SFDC_CDC_CHANNEL';
  public const TRIGGER_TYPE_SFDC_PLATFORM_EVENTS_CHANNEL = 'SFDC_PLATFORM_EVENTS_CHANNEL';
  public const TRIGGER_TYPE_CLOUD_SCHEDULER = 'CLOUD_SCHEDULER';
  public const TRIGGER_TYPE_INTEGRATION_CONNECTOR_TRIGGER = 'INTEGRATION_CONNECTOR_TRIGGER';
  public const TRIGGER_TYPE_PRIVATE_TRIGGER = 'PRIVATE_TRIGGER';
  public const TRIGGER_TYPE_EVENTARC_TRIGGER = 'EVENTARC_TRIGGER';
  protected $collection_key = 'startTasks';
  protected $alertConfigType = EnterpriseCrmEventbusProtoWorkflowAlertConfig::class;
  protected $alertConfigDataType = 'array';
  protected $cloudSchedulerConfigType = EnterpriseCrmEventbusProtoCloudSchedulerConfig::class;
  protected $cloudSchedulerConfigDataType = '';
  
  public $description;
  
  public $enabledClients;
  
  public $errorCatcherId;
  protected $inputVariablesType = EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables::class;
  protected $inputVariablesDataType = '';
  
  public $label;
  
  public $nextTasksExecutionPolicy;
  protected $outputVariablesType = EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables::class;
  protected $outputVariablesDataType = '';
  
  public $pauseWorkflowExecutions;
  protected $positionType = EnterpriseCrmEventbusProtoCoordinate::class;
  protected $positionDataType = '';
  
  public $properties;
  protected $startTasksType = EnterpriseCrmEventbusProtoNextTask::class;
  protected $startTasksDataType = 'array';
  protected $triggerCriteriaType = EnterpriseCrmEventbusProtoTriggerCriteria::class;
  protected $triggerCriteriaDataType = '';
  
  public $triggerId;
  
  public $triggerName;
  
  public $triggerNumber;
  
  public $triggerType;

  
  public function setAlertConfig($alertConfig)
  {
    $this->alertConfig = $alertConfig;
  }
  
  public function getAlertConfig()
  {
    return $this->alertConfig;
  }
  
  public function setCloudSchedulerConfig(EnterpriseCrmEventbusProtoCloudSchedulerConfig $cloudSchedulerConfig)
  {
    $this->cloudSchedulerConfig = $cloudSchedulerConfig;
  }
  
  public function getCloudSchedulerConfig()
  {
    return $this->cloudSchedulerConfig;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnabledClients($enabledClients)
  {
    $this->enabledClients = $enabledClients;
  }
  
  public function getEnabledClients()
  {
    return $this->enabledClients;
  }
  
  public function setErrorCatcherId($errorCatcherId)
  {
    $this->errorCatcherId = $errorCatcherId;
  }
  
  public function getErrorCatcherId()
  {
    return $this->errorCatcherId;
  }
  
  public function setInputVariables(EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables $inputVariables)
  {
    $this->inputVariables = $inputVariables;
  }
  
  public function getInputVariables()
  {
    return $this->inputVariables;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setNextTasksExecutionPolicy($nextTasksExecutionPolicy)
  {
    $this->nextTasksExecutionPolicy = $nextTasksExecutionPolicy;
  }
  
  public function getNextTasksExecutionPolicy()
  {
    return $this->nextTasksExecutionPolicy;
  }
  
  public function setOutputVariables(EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables $outputVariables)
  {
    $this->outputVariables = $outputVariables;
  }
  
  public function getOutputVariables()
  {
    return $this->outputVariables;
  }
  
  public function setPauseWorkflowExecutions($pauseWorkflowExecutions)
  {
    $this->pauseWorkflowExecutions = $pauseWorkflowExecutions;
  }
  
  public function getPauseWorkflowExecutions()
  {
    return $this->pauseWorkflowExecutions;
  }
  
  public function setPosition(EnterpriseCrmEventbusProtoCoordinate $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setStartTasks($startTasks)
  {
    $this->startTasks = $startTasks;
  }
  
  public function getStartTasks()
  {
    return $this->startTasks;
  }
  
  public function setTriggerCriteria(EnterpriseCrmEventbusProtoTriggerCriteria $triggerCriteria)
  {
    $this->triggerCriteria = $triggerCriteria;
  }
  
  public function getTriggerCriteria()
  {
    return $this->triggerCriteria;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setTriggerName($triggerName)
  {
    $this->triggerName = $triggerName;
  }
  
  public function getTriggerName()
  {
    return $this->triggerName;
  }
  
  public function setTriggerNumber($triggerNumber)
  {
    $this->triggerNumber = $triggerNumber;
  }
  
  public function getTriggerNumber()
  {
    return $this->triggerNumber;
  }
  
  public function setTriggerType($triggerType)
  {
    $this->triggerType = $triggerType;
  }
  
  public function getTriggerType()
  {
    return $this->triggerType;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoTriggerConfig::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoTriggerConfig');
