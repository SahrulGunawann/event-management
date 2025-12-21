<?php


namespace Google\Service\WorkflowExecutions;

class StepEntry extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_IN_PROGRESS = 'STATE_IN_PROGRESS';
  
  public const STATE_STATE_SUCCEEDED = 'STATE_SUCCEEDED';
  
  public const STATE_STATE_FAILED = 'STATE_FAILED';
  
  public const STATE_STATE_CANCELLED = 'STATE_CANCELLED';
  
  public const STEP_TYPE_STEP_TYPE_UNSPECIFIED = 'STEP_TYPE_UNSPECIFIED';
  
  public const STEP_TYPE_STEP_ASSIGN = 'STEP_ASSIGN';
  
  public const STEP_TYPE_STEP_STD_LIB_CALL = 'STEP_STD_LIB_CALL';
  
  public const STEP_TYPE_STEP_CONNECTOR_CALL = 'STEP_CONNECTOR_CALL';
  
  public const STEP_TYPE_STEP_SUBWORKFLOW_CALL = 'STEP_SUBWORKFLOW_CALL';
  
  public const STEP_TYPE_STEP_CALL = 'STEP_CALL';
  
  public const STEP_TYPE_STEP_SWITCH = 'STEP_SWITCH';
  
  public const STEP_TYPE_STEP_CONDITION = 'STEP_CONDITION';
  
  public const STEP_TYPE_STEP_FOR = 'STEP_FOR';
  
  public const STEP_TYPE_STEP_FOR_ITERATION = 'STEP_FOR_ITERATION';
  
  public const STEP_TYPE_STEP_PARALLEL_FOR = 'STEP_PARALLEL_FOR';
  
  public const STEP_TYPE_STEP_PARALLEL_BRANCH = 'STEP_PARALLEL_BRANCH';
  
  public const STEP_TYPE_STEP_PARALLEL_BRANCH_ENTRY = 'STEP_PARALLEL_BRANCH_ENTRY';
  
  public const STEP_TYPE_STEP_TRY_RETRY_EXCEPT = 'STEP_TRY_RETRY_EXCEPT';
  
  public const STEP_TYPE_STEP_TRY = 'STEP_TRY';
  
  public const STEP_TYPE_STEP_RETRY = 'STEP_RETRY';
  
  public const STEP_TYPE_STEP_EXCEPT = 'STEP_EXCEPT';
  
  public const STEP_TYPE_STEP_RETURN = 'STEP_RETURN';
  
  public const STEP_TYPE_STEP_RAISE = 'STEP_RAISE';
  
  public const STEP_TYPE_STEP_GOTO = 'STEP_GOTO';
  
  public $createTime;
  
  public $entryId;
  protected $exceptionType = Exception::class;
  protected $exceptionDataType = '';
  
  public $name;
  protected $navigationInfoType = NavigationInfo::class;
  protected $navigationInfoDataType = '';
  
  public $routine;
  
  public $state;
  
  public $step;
  protected $stepEntryMetadataType = StepEntryMetadata::class;
  protected $stepEntryMetadataDataType = '';
  
  public $stepType;
  
  public $updateTime;
  protected $variableDataType = VariableData::class;
  protected $variableDataDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEntryId($entryId)
  {
    $this->entryId = $entryId;
  }
  
  public function getEntryId()
  {
    return $this->entryId;
  }
  
  public function setException(Exception $exception)
  {
    $this->exception = $exception;
  }
  
  public function getException()
  {
    return $this->exception;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNavigationInfo(NavigationInfo $navigationInfo)
  {
    $this->navigationInfo = $navigationInfo;
  }
  
  public function getNavigationInfo()
  {
    return $this->navigationInfo;
  }
  
  public function setRoutine($routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
  
  public function setStepEntryMetadata(StepEntryMetadata $stepEntryMetadata)
  {
    $this->stepEntryMetadata = $stepEntryMetadata;
  }
  
  public function getStepEntryMetadata()
  {
    return $this->stepEntryMetadata;
  }
  
  public function setStepType($stepType)
  {
    $this->stepType = $stepType;
  }
  
  public function getStepType()
  {
    return $this->stepType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVariableData(VariableData $variableData)
  {
    $this->variableData = $variableData;
  }
  
  public function getVariableData()
  {
    return $this->variableData;
  }
}


class_alias(StepEntry::class, 'Google_Service_WorkflowExecutions_StepEntry');
