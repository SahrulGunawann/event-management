<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceAgentDataEvents extends \Google\Collection
{
  protected $collection_key = 'event';
  protected $eventType = GoogleCloudAiplatformV1Content::class;
  protected $eventDataType = 'array';

  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstanceAgentDataEvents::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceAgentDataEvents');
