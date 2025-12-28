<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AddExecutionEventsRequest extends \Google\Collection
{
  protected $collection_key = 'events';
  protected $eventsType = GoogleCloudAiplatformV1Event::class;
  protected $eventsDataType = 'array';

  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
}


class_alias(GoogleCloudAiplatformV1AddExecutionEventsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AddExecutionEventsRequest');
