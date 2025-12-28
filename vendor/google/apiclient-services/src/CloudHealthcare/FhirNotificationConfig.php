<?php


namespace Google\Service\CloudHealthcare;

class FhirNotificationConfig extends \Google\Model
{
  
  public $pubsubTopic;
  
  public $sendFullResource;
  
  public $sendPreviousResourceOnDelete;

  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setSendFullResource($sendFullResource)
  {
    $this->sendFullResource = $sendFullResource;
  }
  
  public function getSendFullResource()
  {
    return $this->sendFullResource;
  }
  
  public function setSendPreviousResourceOnDelete($sendPreviousResourceOnDelete)
  {
    $this->sendPreviousResourceOnDelete = $sendPreviousResourceOnDelete;
  }
  
  public function getSendPreviousResourceOnDelete()
  {
    return $this->sendPreviousResourceOnDelete;
  }
}


class_alias(FhirNotificationConfig::class, 'Google_Service_CloudHealthcare_FhirNotificationConfig');
