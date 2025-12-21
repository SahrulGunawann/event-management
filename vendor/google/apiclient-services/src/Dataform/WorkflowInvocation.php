<?php


namespace Google\Service\Dataform;

class WorkflowInvocation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELING = 'CANCELING';
  
  public $compilationResult;
  protected $dataEncryptionStateType = DataEncryptionState::class;
  protected $dataEncryptionStateDataType = '';
  
  public $internalMetadata;
  protected $invocationConfigType = InvocationConfig::class;
  protected $invocationConfigDataType = '';
  protected $invocationTimingType = Interval::class;
  protected $invocationTimingDataType = '';
  
  public $name;
  protected $privateResourceMetadataType = PrivateResourceMetadata::class;
  protected $privateResourceMetadataDataType = '';
  
  public $resolvedCompilationResult;
  
  public $state;
  
  public $workflowConfig;

  
  public function setCompilationResult($compilationResult)
  {
    $this->compilationResult = $compilationResult;
  }
  
  public function getCompilationResult()
  {
    return $this->compilationResult;
  }
  
  public function setDataEncryptionState(DataEncryptionState $dataEncryptionState)
  {
    $this->dataEncryptionState = $dataEncryptionState;
  }
  
  public function getDataEncryptionState()
  {
    return $this->dataEncryptionState;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
  }
  
  public function setInvocationConfig(InvocationConfig $invocationConfig)
  {
    $this->invocationConfig = $invocationConfig;
  }
  
  public function getInvocationConfig()
  {
    return $this->invocationConfig;
  }
  
  public function setInvocationTiming(Interval $invocationTiming)
  {
    $this->invocationTiming = $invocationTiming;
  }
  
  public function getInvocationTiming()
  {
    return $this->invocationTiming;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateResourceMetadata(PrivateResourceMetadata $privateResourceMetadata)
  {
    $this->privateResourceMetadata = $privateResourceMetadata;
  }
  
  public function getPrivateResourceMetadata()
  {
    return $this->privateResourceMetadata;
  }
  
  public function setResolvedCompilationResult($resolvedCompilationResult)
  {
    $this->resolvedCompilationResult = $resolvedCompilationResult;
  }
  
  public function getResolvedCompilationResult()
  {
    return $this->resolvedCompilationResult;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setWorkflowConfig($workflowConfig)
  {
    $this->workflowConfig = $workflowConfig;
  }
  
  public function getWorkflowConfig()
  {
    return $this->workflowConfig;
  }
}


class_alias(WorkflowInvocation::class, 'Google_Service_Dataform_WorkflowInvocation');
