<?php


namespace Google\Service\Dataform;

class WorkflowInvocationAction extends \Google\Model
{
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  protected $bigqueryActionType = BigQueryAction::class;
  protected $bigqueryActionDataType = '';
  protected $canonicalTargetType = Target::class;
  protected $canonicalTargetDataType = '';
  protected $dataPreparationActionType = DataPreparationAction::class;
  protected $dataPreparationActionDataType = '';
  
  public $failureReason;
  
  public $internalMetadata;
  protected $invocationTimingType = Interval::class;
  protected $invocationTimingDataType = '';
  protected $notebookActionType = NotebookAction::class;
  protected $notebookActionDataType = '';
  
  public $state;
  protected $targetType = Target::class;
  protected $targetDataType = '';

  
  public function setBigqueryAction(BigQueryAction $bigqueryAction)
  {
    $this->bigqueryAction = $bigqueryAction;
  }
  
  public function getBigqueryAction()
  {
    return $this->bigqueryAction;
  }
  
  public function setCanonicalTarget(Target $canonicalTarget)
  {
    $this->canonicalTarget = $canonicalTarget;
  }
  
  public function getCanonicalTarget()
  {
    return $this->canonicalTarget;
  }
  
  public function setDataPreparationAction(DataPreparationAction $dataPreparationAction)
  {
    $this->dataPreparationAction = $dataPreparationAction;
  }
  
  public function getDataPreparationAction()
  {
    return $this->dataPreparationAction;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
  }
  
  public function setInvocationTiming(Interval $invocationTiming)
  {
    $this->invocationTiming = $invocationTiming;
  }
  
  public function getInvocationTiming()
  {
    return $this->invocationTiming;
  }
  
  public function setNotebookAction(NotebookAction $notebookAction)
  {
    $this->notebookAction = $notebookAction;
  }
  
  public function getNotebookAction()
  {
    return $this->notebookAction;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTarget(Target $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(WorkflowInvocationAction::class, 'Google_Service_Dataform_WorkflowInvocationAction');
