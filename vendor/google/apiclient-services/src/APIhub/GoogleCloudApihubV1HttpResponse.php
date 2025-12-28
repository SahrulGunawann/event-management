<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HttpResponse extends \Google\Model
{
  protected $headersType = GoogleCloudApihubV1Header::class;
  protected $headersDataType = 'map';
  
  public $responseCodes;

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setResponseCodes($responseCodes)
  {
    $this->responseCodes = $responseCodes;
  }
  
  public function getResponseCodes()
  {
    return $this->responseCodes;
  }
}


class_alias(GoogleCloudApihubV1HttpResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1HttpResponse');
