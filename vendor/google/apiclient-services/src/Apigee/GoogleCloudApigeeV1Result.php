<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Result extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $internal_gapi_mappings = [
        "actionResult" => "ActionResult",
  ];
  
  public $actionResult;
  protected $accessListType = GoogleCloudApigeeV1Access::class;
  protected $accessListDataType = 'array';
  
  public $content;
  protected $headersType = GoogleCloudApigeeV1Property::class;
  protected $headersDataType = 'array';
  protected $propertiesType = GoogleCloudApigeeV1Properties::class;
  protected $propertiesDataType = '';
  
  public $reasonPhrase;
  
  public $statusCode;
  
  public $timestamp;
  
  public $uRI;
  
  public $verb;

  
  public function setActionResult($actionResult)
  {
    $this->actionResult = $actionResult;
  }
  
  public function getActionResult()
  {
    return $this->actionResult;
  }
  
  public function setAccessList($accessList)
  {
    $this->accessList = $accessList;
  }
  
  public function getAccessList()
  {
    return $this->accessList;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setProperties(GoogleCloudApigeeV1Properties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setReasonPhrase($reasonPhrase)
  {
    $this->reasonPhrase = $reasonPhrase;
  }
  
  public function getReasonPhrase()
  {
    return $this->reasonPhrase;
  }
  
  public function setStatusCode($statusCode)
  {
    $this->statusCode = $statusCode;
  }
  
  public function getStatusCode()
  {
    return $this->statusCode;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setURI($uRI)
  {
    $this->uRI = $uRI;
  }
  
  public function getURI()
  {
    return $this->uRI;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
}


class_alias(GoogleCloudApigeeV1Result::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Result');
