<?php


namespace Google\Service\DataManager;

class IngestEventsRequest extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_HEX = 'HEX';
  
  public const ENCODING_BASE64 = 'BASE64';
  protected $collection_key = 'events';
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  protected $destinationsType = Destination::class;
  protected $destinationsDataType = 'array';
  
  public $encoding;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  protected $eventsType = Event::class;
  protected $eventsDataType = 'array';
  
  public $validateOnly;

  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(IngestEventsRequest::class, 'Google_Service_DataManager_IngestEventsRequest');
