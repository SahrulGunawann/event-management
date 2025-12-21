<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSource extends \Google\Collection
{
  protected $collection_key = 'events';
  protected $eventsType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSourceEvent::class;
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


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSource');
