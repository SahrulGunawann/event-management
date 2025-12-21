<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GetAsyncQueryResultUrlResponse extends \Google\Collection
{
  protected $collection_key = 'urls';
  protected $urlsType = GoogleCloudApigeeV1GetAsyncQueryResultUrlResponseURLInfo::class;
  protected $urlsDataType = 'array';

  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(GoogleCloudApigeeV1GetAsyncQueryResultUrlResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GetAsyncQueryResultUrlResponse');
