<?php


namespace Google\Service\Dataflow;

class PipelineDescription extends \Google\Collection
{
  protected $collection_key = 'originalPipelineTransform';
  protected $displayDataType = DisplayData::class;
  protected $displayDataDataType = 'array';
  protected $executionPipelineStageType = ExecutionStageSummary::class;
  protected $executionPipelineStageDataType = 'array';
  protected $originalPipelineTransformType = TransformSummary::class;
  protected $originalPipelineTransformDataType = 'array';
  
  public $stepNamesHash;

  
  public function setDisplayData($displayData)
  {
    $this->displayData = $displayData;
  }
  
  public function getDisplayData()
  {
    return $this->displayData;
  }
  
  public function setExecutionPipelineStage($executionPipelineStage)
  {
    $this->executionPipelineStage = $executionPipelineStage;
  }
  
  public function getExecutionPipelineStage()
  {
    return $this->executionPipelineStage;
  }
  
  public function setOriginalPipelineTransform($originalPipelineTransform)
  {
    $this->originalPipelineTransform = $originalPipelineTransform;
  }
  
  public function getOriginalPipelineTransform()
  {
    return $this->originalPipelineTransform;
  }
  
  public function setStepNamesHash($stepNamesHash)
  {
    $this->stepNamesHash = $stepNamesHash;
  }
  
  public function getStepNamesHash()
  {
    return $this->stepNamesHash;
  }
}


class_alias(PipelineDescription::class, 'Google_Service_Dataflow_PipelineDescription');
