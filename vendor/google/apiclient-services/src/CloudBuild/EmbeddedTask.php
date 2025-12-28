<?php


namespace Google\Service\CloudBuild;

class EmbeddedTask extends \Google\Model
{
  
  public $annotations;
  protected $taskSpecType = TaskSpec::class;
  protected $taskSpecDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setTaskSpec(TaskSpec $taskSpec)
  {
    $this->taskSpec = $taskSpec;
  }
  
  public function getTaskSpec()
  {
    return $this->taskSpec;
  }
}


class_alias(EmbeddedTask::class, 'Google_Service_CloudBuild_EmbeddedTask');
