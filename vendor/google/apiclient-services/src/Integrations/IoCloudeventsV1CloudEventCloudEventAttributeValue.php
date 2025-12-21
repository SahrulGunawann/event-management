<?php


namespace Google\Service\Integrations;

class IoCloudeventsV1CloudEventCloudEventAttributeValue extends \Google\Model
{
  
  public $ceBoolean;
  
  public $ceBytes;
  
  public $ceInteger;
  
  public $ceString;
  
  public $ceTimestamp;
  
  public $ceUri;
  
  public $ceUriRef;

  
  public function setCeBoolean($ceBoolean)
  {
    $this->ceBoolean = $ceBoolean;
  }
  
  public function getCeBoolean()
  {
    return $this->ceBoolean;
  }
  
  public function setCeBytes($ceBytes)
  {
    $this->ceBytes = $ceBytes;
  }
  
  public function getCeBytes()
  {
    return $this->ceBytes;
  }
  
  public function setCeInteger($ceInteger)
  {
    $this->ceInteger = $ceInteger;
  }
  
  public function getCeInteger()
  {
    return $this->ceInteger;
  }
  
  public function setCeString($ceString)
  {
    $this->ceString = $ceString;
  }
  
  public function getCeString()
  {
    return $this->ceString;
  }
  
  public function setCeTimestamp($ceTimestamp)
  {
    $this->ceTimestamp = $ceTimestamp;
  }
  
  public function getCeTimestamp()
  {
    return $this->ceTimestamp;
  }
  
  public function setCeUri($ceUri)
  {
    $this->ceUri = $ceUri;
  }
  
  public function getCeUri()
  {
    return $this->ceUri;
  }
  
  public function setCeUriRef($ceUriRef)
  {
    $this->ceUriRef = $ceUriRef;
  }
  
  public function getCeUriRef()
  {
    return $this->ceUriRef;
  }
}


class_alias(IoCloudeventsV1CloudEventCloudEventAttributeValue::class, 'Google_Service_Integrations_IoCloudeventsV1CloudEventCloudEventAttributeValue');
