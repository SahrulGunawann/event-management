<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1TelephonyDtmfEvents extends \Google\Collection
{
  protected $collection_key = 'dtmfEvents';
  
  public $dtmfEvents;

  
  public function setDtmfEvents($dtmfEvents)
  {
    $this->dtmfEvents = $dtmfEvents;
  }
  
  public function getDtmfEvents()
  {
    return $this->dtmfEvents;
  }
}


class_alias(GoogleCloudDialogflowV2beta1TelephonyDtmfEvents::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1TelephonyDtmfEvents');
