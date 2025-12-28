<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EndpointAttachment extends \Google\Model
{
  
  public const CONNECTION_STATE_CONNECTION_STATE_UNSPECIFIED = 'CONNECTION_STATE_UNSPECIFIED';
  
  public const CONNECTION_STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const CONNECTION_STATE_PENDING = 'PENDING';
  
  public const CONNECTION_STATE_ACCEPTED = 'ACCEPTED';
  
  public const CONNECTION_STATE_REJECTED = 'REJECTED';
  
  public const CONNECTION_STATE_CLOSED = 'CLOSED';
  
  public const CONNECTION_STATE_FROZEN = 'FROZEN';
  
  public const CONNECTION_STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $connectionState;
  
  public $host;
  
  public $location;
  
  public $name;
  
  public $serviceAttachment;
  
  public $state;

  
  public function setConnectionState($connectionState)
  {
    $this->connectionState = $connectionState;
  }
  
  public function getConnectionState()
  {
    return $this->connectionState;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1EndpointAttachment::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EndpointAttachment');
