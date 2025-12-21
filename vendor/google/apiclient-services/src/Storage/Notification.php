<?php


namespace Google\Service\Storage;

class Notification extends \Google\Collection
{
  protected $collection_key = 'event_types';
  protected $internal_gapi_mappings = [
        "customAttributes" => "custom_attributes",
        "eventTypes" => "event_types",
        "objectNamePrefix" => "object_name_prefix",
        "payloadFormat" => "payload_format",
  ];
  
  public $customAttributes;
  
  public $etag;
  
  public $eventTypes;
  
  public $id;
  
  public $kind;
  
  public $objectNamePrefix;
  
  public $payloadFormat;
  
  public $selfLink;
  
  public $topic;

  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEventTypes($eventTypes)
  {
    $this->eventTypes = $eventTypes;
  }
  
  public function getEventTypes()
  {
    return $this->eventTypes;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setObjectNamePrefix($objectNamePrefix)
  {
    $this->objectNamePrefix = $objectNamePrefix;
  }
  
  public function getObjectNamePrefix()
  {
    return $this->objectNamePrefix;
  }
  
  public function setPayloadFormat($payloadFormat)
  {
    $this->payloadFormat = $payloadFormat;
  }
  
  public function getPayloadFormat()
  {
    return $this->payloadFormat;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(Notification::class, 'Google_Service_Storage_Notification');
