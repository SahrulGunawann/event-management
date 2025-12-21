<?php


namespace Google\Service\ToolResults;

class Step extends \Google\Collection
{
  
  public const STATE_unknownState = 'unknownState';
  
  public const STATE_pending = 'pending';
  
  public const STATE_inProgress = 'inProgress';
  
  public const STATE_complete = 'complete';
  protected $collection_key = 'labels';
  protected $completionTimeType = Timestamp::class;
  protected $completionTimeDataType = '';
  protected $creationTimeType = Timestamp::class;
  protected $creationTimeDataType = '';
  
  public $description;
  protected $deviceUsageDurationType = Duration::class;
  protected $deviceUsageDurationDataType = '';
  protected $dimensionValueType = StepDimensionValueEntry::class;
  protected $dimensionValueDataType = 'array';
  
  public $hasImages;
  protected $labelsType = StepLabelsEntry::class;
  protected $labelsDataType = 'array';
  protected $multiStepType = MultiStep::class;
  protected $multiStepDataType = '';
  
  public $name;
  protected $outcomeType = Outcome::class;
  protected $outcomeDataType = '';
  protected $runDurationType = Duration::class;
  protected $runDurationDataType = '';
  
  public $state;
  
  public $stepId;
  protected $testExecutionStepType = TestExecutionStep::class;
  protected $testExecutionStepDataType = '';
  protected $toolExecutionStepType = ToolExecutionStep::class;
  protected $toolExecutionStepDataType = '';

  
  public function setCompletionTime(Timestamp $completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setCreationTime(Timestamp $creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDeviceUsageDuration(Duration $deviceUsageDuration)
  {
    $this->deviceUsageDuration = $deviceUsageDuration;
  }
  
  public function getDeviceUsageDuration()
  {
    return $this->deviceUsageDuration;
  }
  
  public function setDimensionValue($dimensionValue)
  {
    $this->dimensionValue = $dimensionValue;
  }
  
  public function getDimensionValue()
  {
    return $this->dimensionValue;
  }
  
  public function setHasImages($hasImages)
  {
    $this->hasImages = $hasImages;
  }
  
  public function getHasImages()
  {
    return $this->hasImages;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMultiStep(MultiStep $multiStep)
  {
    $this->multiStep = $multiStep;
  }
  
  public function getMultiStep()
  {
    return $this->multiStep;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutcome(Outcome $outcome)
  {
    $this->outcome = $outcome;
  }
  
  public function getOutcome()
  {
    return $this->outcome;
  }
  
  public function setRunDuration(Duration $runDuration)
  {
    $this->runDuration = $runDuration;
  }
  
  public function getRunDuration()
  {
    return $this->runDuration;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStepId($stepId)
  {
    $this->stepId = $stepId;
  }
  
  public function getStepId()
  {
    return $this->stepId;
  }
  
  public function setTestExecutionStep(TestExecutionStep $testExecutionStep)
  {
    $this->testExecutionStep = $testExecutionStep;
  }
  
  public function getTestExecutionStep()
  {
    return $this->testExecutionStep;
  }
  
  public function setToolExecutionStep(ToolExecutionStep $toolExecutionStep)
  {
    $this->toolExecutionStep = $toolExecutionStep;
  }
  
  public function getToolExecutionStep()
  {
    return $this->toolExecutionStep;
  }
}


class_alias(Step::class, 'Google_Service_ToolResults_Step');
