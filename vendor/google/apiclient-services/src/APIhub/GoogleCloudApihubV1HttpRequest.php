<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HttpRequest extends \Google\Model
{
  protected $headersType = GoogleCloudApihubV1Header::class;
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


class_alias(GoogleCloudApihubV1HttpRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1HttpRequest');
