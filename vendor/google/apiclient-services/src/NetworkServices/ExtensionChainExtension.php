<?php


namespace Google\Service\NetworkServices;

class ExtensionChainExtension extends \Google\Collection
{
  
  public const REQUEST_BODY_SEND_MODE_BODY_SEND_MODE_UNSPECIFIED = 'BODY_SEND_MODE_UNSPECIFIED';
  
  public const REQUEST_BODY_SEND_MODE_BODY_SEND_MODE_STREAMED = 'BODY_SEND_MODE_STREAMED';
  
  public const REQUEST_BODY_SEND_MODE_BODY_SEND_MODE_FULL_DUPLEX_STREAMED = 'BODY_SEND_MODE_FULL_DUPLEX_STREAMED';
  
  public const RESPONSE_BODY_SEND_MODE_BODY_SEND_MODE_UNSPECIFIED = 'BODY_SEND_MODE_UNSPECIFIED';
  
  public const RESPONSE_BODY_SEND_MODE_BODY_SEND_MODE_STREAMED = 'BODY_SEND_MODE_STREAMED';
  
  public const RESPONSE_BODY_SEND_MODE_BODY_SEND_MODE_FULL_DUPLEX_STREAMED = 'BODY_SEND_MODE_FULL_DUPLEX_STREAMED';
  protected $collection_key = 'supportedEvents';
  
  public $authority;
  
  public $failOpen;
  
  public $forwardHeaders;
  
  public $metadata;
  
  public $name;
  
  public $observabilityMode;
  
  public $requestBodySendMode;
  
  public $responseBodySendMode;
  
  public $service;
  
  public $supportedEvents;
  
  public $timeout;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setFailOpen($failOpen)
  {
    $this->failOpen = $failOpen;
  }
  
  public function getFailOpen()
  {
    return $this->failOpen;
  }
  
  public function setForwardHeaders($forwardHeaders)
  {
    $this->forwardHeaders = $forwardHeaders;
  }
  
  public function getForwardHeaders()
  {
    return $this->forwardHeaders;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservabilityMode($observabilityMode)
  {
    $this->observabilityMode = $observabilityMode;
  }
  
  public function getObservabilityMode()
  {
    return $this->observabilityMode;
  }
  
  public function setRequestBodySendMode($requestBodySendMode)
  {
    $this->requestBodySendMode = $requestBodySendMode;
  }
  
  public function getRequestBodySendMode()
  {
    return $this->requestBodySendMode;
  }
  
  public function setResponseBodySendMode($responseBodySendMode)
  {
    $this->responseBodySendMode = $responseBodySendMode;
  }
  
  public function getResponseBodySendMode()
  {
    return $this->responseBodySendMode;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setSupportedEvents($supportedEvents)
  {
    $this->supportedEvents = $supportedEvents;
  }
  
  public function getSupportedEvents()
  {
    return $this->supportedEvents;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(ExtensionChainExtension::class, 'Google_Service_NetworkServices_ExtensionChainExtension');
