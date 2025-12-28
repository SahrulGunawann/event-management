<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Event extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INPUT = 'INPUT';
  
  public const TYPE_OUTPUT = 'OUTPUT';
  
  public $artifact;
  
  public $eventTime;
  
  public $execution;
  
  public $labels;
  
  public $type;

  
  public function setArtifact($artifact)
  {
    $this->artifact = $artifact;
  }
  
  public function getArtifact()
  {
    return $this->artifact;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setExecution($execution)
  {
    $this->execution = $execution;
  }
  
  public function getExecution()
  {
    return $this->execution;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1Event::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Event');
