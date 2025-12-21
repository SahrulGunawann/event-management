<?php


namespace Google\Service\APIManagement;

class HttpOperationHttpRequest extends \Google\Model
{
  protected $headersType = HttpOperationHeader::class;
  protected $headersDataType = 'map';

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
}


class_alias(HttpOperationHttpRequest::class, 'Google_Service_APIManagement_HttpOperationHttpRequest');
