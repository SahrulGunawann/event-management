<?php


namespace Google\Service\Storagetransfer;

class NotificationConfig extends \Google\Collection
{
  
  public const PAYLOAD_FORMAT_PAYLOAD_FORMAT_UNSPECIFIED = 'PAYLOAD_FORMAT_UNSPECIFIED';
  
  public const PAYLOAD_FORMAT_NONE = 'NONE';
  
  public const PAYLOAD_FORMAT_JSON = 'JSON';
  protected $collection_key = 'eventTypes';
  
  public $eventTypes;
  
  public $payloadFormat;
  
  public $pubsubTopic;

  
  public function setEventTypes($eventTypes)
  {
    $this->eventTypes = $eventTypes;
  }
  
  public function getEventTypes()
  {
    return $this->eventTypes;
  }
  
  public function setPayloadFormat($payloadFormat)
  {
    $this->payloadFormat = $payloadFormat;
  }
  
  public function getPayloadFormat()
  {
    return $this->payloadFormat;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(NotificationConfig::class, 'Google_Service_Storagetransfer_NotificationConfig');
