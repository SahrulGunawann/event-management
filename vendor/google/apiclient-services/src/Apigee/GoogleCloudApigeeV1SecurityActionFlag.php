<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityActionFlag extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $headersType = GoogleCloudApigeeV1SecurityActionHttpHeader::class;
  protected $headersDataType = 'array';

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
}


class_alias(GoogleCloudApigeeV1SecurityActionFlag::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityActionFlag');
