<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteEventRequest extends \Google\Model
{
  protected $cloudEventType = IoCloudeventsV1CloudEvent::class;
  protected $cloudEventDataType = '';

  
  public function setCloudEvent(IoCloudeventsV1CloudEvent $cloudEvent)
  {
    $this->cloudEvent = $cloudEvent;
  }
  
  public function getCloudEvent()
  {
    return $this->cloudEvent;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecuteEventRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteEventRequest');
