<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ExecutionTemplate extends \Google\Model
{
  
  public $annotations;
  
  public $labels;
  
  public $parallelism;
  
  public $taskCount;
  protected $templateType = GoogleCloudRunV2TaskTemplate::class;
  protected $templateDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setParallelism($parallelism)
  {
    $this->parallelism = $parallelism;
  }
  
  public function getParallelism()
  {
    return $this->parallelism;
  }
  
  public function setTaskCount($taskCount)
  {
    $this->taskCount = $taskCount;
  }
  
  public function getTaskCount()
  {
    return $this->taskCount;
  }
  
  public function setTemplate(GoogleCloudRunV2TaskTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(GoogleCloudRunV2ExecutionTemplate::class, 'Google_Service_CloudRun_GoogleCloudRunV2ExecutionTemplate');
