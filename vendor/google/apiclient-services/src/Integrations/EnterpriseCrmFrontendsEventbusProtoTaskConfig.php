<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoTaskConfig extends \Google\Collection
{
  
  public const EXTERNAL_TASK_TYPE_EXTERNAL_TASK_TYPE_UNSPECIFIED = 'EXTERNAL_TASK_TYPE_UNSPECIFIED';
  
  public const EXTERNAL_TASK_TYPE_NORMAL_TASK = 'NORMAL_TASK';
  
  public const EXTERNAL_TASK_TYPE_ERROR_TASK = 'ERROR_TASK';
  
  public const JSON_VALIDATION_OPTION_UNSPECIFIED_JSON_VALIDATION_OPTION = 'UNSPECIFIED_JSON_VALIDATION_OPTION';
  
  public const JSON_VALIDATION_OPTION_SKIP = 'SKIP';
  
  public const JSON_VALIDATION_OPTION_PRE_EXECUTION = 'PRE_EXECUTION';
  
  public const JSON_VALIDATION_OPTION_POST_EXECUTION = 'POST_EXECUTION';
  
  public const JSON_VALIDATION_OPTION_PRE_POST_EXECUTION = 'PRE_POST_EXECUTION';
  
  public const NEXT_TASKS_EXECUTION_POLICY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const NEXT_TASKS_EXECUTION_POLICY_RUN_ALL_MATCH = 'RUN_ALL_MATCH';
  
  public const NEXT_TASKS_EXECUTION_POLICY_RUN_FIRST_MATCH = 'RUN_FIRST_MATCH';
  
  public const TASK_EXECUTION_STRATEGY_WHEN_ALL_SUCCEED = 'WHEN_ALL_SUCCEED';
  
  public const TASK_EXECUTION_STRATEGY_WHEN_ANY_SUCCEED = 'WHEN_ANY_SUCCEED';
  
  public const TASK_EXECUTION_STRATEGY_WHEN_ALL_TASKS_AND_CONDITIONS_SUCCEED = 'WHEN_ALL_TASKS_AND_CONDITIONS_SUCCEED';
  
  public const TASK_TYPE_TASK = 'TASK';
  
  public const TASK_TYPE_ASIS_TEMPLATE = 'ASIS_TEMPLATE';
  
  public const TASK_TYPE_IO_TEMPLATE = 'IO_TEMPLATE';
  protected $collection_key = 'nextTasks';
  protected $alertConfigsType = EnterpriseCrmEventbusProtoTaskAlertConfig::class;
  protected $alertConfigsDataType = 'array';
  protected $conditionalFailurePoliciesType = EnterpriseCrmEventbusProtoConditionalFailurePolicies::class;
  protected $conditionalFailurePoliciesDataType = '';
  
  public $createTime;
  
  public $creatorEmail;
  
  public $description;
  
  public $disableStrictTypeValidation;
  
  public $errorCatcherId;
  
  public $externalTaskType;
  protected $failurePolicyType = EnterpriseCrmEventbusProtoFailurePolicy::class;
  protected $failurePolicyDataType = '';
  
  public $incomingEdgeCount;
  
  public $jsonValidationOption;
  
  public $label;
  
  public $lastModifiedTime;
  protected $nextTasksType = EnterpriseCrmEventbusProtoNextTask::class;
  protected $nextTasksDataType = 'array';
  
  public $nextTasksExecutionPolicy;
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
  protected $parametersDataType = 'map';
  protected $positionType = EnterpriseCrmEventbusProtoCoordinate::class;
  protected $positionDataType = '';
  
  public $precondition;
  
  public $preconditionLabel;
  protected $rollbackStrategyType = EnterpriseCrmFrontendsEventbusProtoRollbackStrategy::class;
  protected $rollbackStrategyDataType = '';
  protected $successPolicyType = EnterpriseCrmEventbusProtoSuccessPolicy::class;
  protected $successPolicyDataType = '';
  protected $synchronousCallFailurePolicyType = EnterpriseCrmEventbusProtoFailurePolicy::class;
  protected $synchronousCallFailurePolicyDataType = '';
  protected $taskEntityType = EnterpriseCrmFrontendsEventbusProtoTaskEntity::class;
  protected $taskEntityDataType = '';
  
  public $taskExecutionStrategy;
  
  public $taskName;
  
  public $taskNumber;
  
  public $taskSpec;
  
  public $taskTemplateName;
  
  public $taskType;

  
  public function setAlertConfigs($alertConfigs)
  {
    $this->alertConfigs = $alertConfigs;
  }
  
  public function getAlertConfigs()
  {
    return $this->alertConfigs;
  }
  
  public function setConditionalFailurePolicies(EnterpriseCrmEventbusProtoConditionalFailurePolicies $conditionalFailurePolicies)
  {
    $this->conditionalFailurePolicies = $conditionalFailurePolicies;
  }
  
  public function getConditionalFailurePolicies()
  {
    return $this->conditionalFailurePolicies;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorEmail($creatorEmail)
  {
    $this->creatorEmail = $creatorEmail;
  }
  
  public function getCreatorEmail()
  {
    return $this->creatorEmail;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableStrictTypeValidation($disableStrictTypeValidation)
  {
    $this->disableStrictTypeValidation = $disableStrictTypeValidation;
  }
  
  public function getDisableStrictTypeValidation()
  {
    return $this->disableStrictTypeValidation;
  }
  
  public function setErrorCatcherId($errorCatcherId)
  {
    $this->errorCatcherId = $errorCatcherId;
  }
  
  public function getErrorCatcherId()
  {
    return $this->errorCatcherId;
  }
  
  public function setExternalTaskType($externalTaskType)
  {
    $this->externalTaskType = $externalTaskType;
  }
  
  public function getExternalTaskType()
  {
    return $this->externalTaskType;
  }
  
  public function setFailurePolicy(EnterpriseCrmEventbusProtoFailurePolicy $failurePolicy)
  {
    $this->failurePolicy = $failurePolicy;
  }
  
  public function getFailurePolicy()
  {
    return $this->failurePolicy;
  }
  
  public function setIncomingEdgeCount($incomingEdgeCount)
  {
    $this->incomingEdgeCount = $incomingEdgeCount;
  }
  
  public function getIncomingEdgeCount()
  {
    return $this->incomingEdgeCount;
  }
  
  public function setJsonValidationOption($jsonValidationOption)
  {
    $this->jsonValidationOption = $jsonValidationOption;
  }
  
  public function getJsonValidationOption()
  {
    return $this->jsonValidationOption;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setNextTasks($nextTasks)
  {
    $this->nextTasks = $nextTasks;
  }
  
  public function getNextTasks()
  {
    return $this->nextTasks;
  }
  
  public function setNextTasksExecutionPolicy($nextTasksExecutionPolicy)
  {
    $this->nextTasksExecutionPolicy = $nextTasksExecutionPolicy;
  }
  
  public function getNextTasksExecutionPolicy()
  {
    return $this->nextTasksExecutionPolicy;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPosition(EnterpriseCrmEventbusProtoCoordinate $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setPrecondition($precondition)
  {
    $this->precondition = $precondition;
  }
  
  public function getPrecondition()
  {
    return $this->precondition;
  }
  
  public function setPreconditionLabel($preconditionLabel)
  {
    $this->preconditionLabel = $preconditionLabel;
  }
  
  public function getPreconditionLabel()
  {
    return $this->preconditionLabel;
  }
  
  public function setRollbackStrategy(EnterpriseCrmFrontendsEventbusProtoRollbackStrategy $rollbackStrategy)
  {
    $this->rollbackStrategy = $rollbackStrategy;
  }
  
  public function getRollbackStrategy()
  {
    return $this->rollbackStrategy;
  }
  
  public function setSuccessPolicy(EnterpriseCrmEventbusProtoSuccessPolicy $successPolicy)
  {
    $this->successPolicy = $successPolicy;
  }
  
  public function getSuccessPolicy()
  {
    return $this->successPolicy;
  }
  
  public function setSynchronousCallFailurePolicy(EnterpriseCrmEventbusProtoFailurePolicy $synchronousCallFailurePolicy)
  {
    $this->synchronousCallFailurePolicy = $synchronousCallFailurePolicy;
  }
  
  public function getSynchronousCallFailurePolicy()
  {
    return $this->synchronousCallFailurePolicy;
  }
  
  public function setTaskEntity(EnterpriseCrmFrontendsEventbusProtoTaskEntity $taskEntity)
  {
    $this->taskEntity = $taskEntity;
  }
  
  public function getTaskEntity()
  {
    return $this->taskEntity;
  }
  
  public function setTaskExecutionStrategy($taskExecutionStrategy)
  {
    $this->taskExecutionStrategy = $taskExecutionStrategy;
  }
  
  public function getTaskExecutionStrategy()
  {
    return $this->taskExecutionStrategy;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
  
  public function setTaskSpec($taskSpec)
  {
    $this->taskSpec = $taskSpec;
  }
  
  public function getTaskSpec()
  {
    return $this->taskSpec;
  }
  
  public function setTaskTemplateName($taskTemplateName)
  {
    $this->taskTemplateName = $taskTemplateName;
  }
  
  public function getTaskTemplateName()
  {
    return $this->taskTemplateName;
  }
  
  public function setTaskType($taskType)
  {
    $this->taskType = $taskType;
  }
  
  public function getTaskType()
  {
    return $this->taskType;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoTaskConfig::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoTaskConfig');
