<?php


namespace Google\Service\APIManagement;

class HttpOperationHttpResponse extends \Google\Model
{
  protected $headersType = HttpOperationHeader::class;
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


class_alias(HttpOperationHttpResponse::class, 'Google_Service_APIManagement_HttpOperationHttpResponse');
