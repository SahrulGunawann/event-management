<?php


namespace Google\Service\Genomics;

class RunPipelineRequest extends \Google\Model
{
  
  public $labels;
  protected $pipelineType = Pipeline::class;
  protected $pipelineDataType = '';
  
  public $pubSubTopic;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPipeline(Pipeline $pipeline)
  {
    $this->pipeline = $pipeline;
  }
  
  public function getPipeline()
  {
    return $this->pipeline;
  }
  
  public function setPubSubTopic($pubSubTopic)
  {
    $this->pubSubTopic = $pubSubTopic;
  }
  
  public function getPubSubTopic()
  {
    return $this->pubSubTopic;
  }
}


class_alias(RunPipelineRequest::class, 'Google_Service_Genomics_RunPipelineRequest');
