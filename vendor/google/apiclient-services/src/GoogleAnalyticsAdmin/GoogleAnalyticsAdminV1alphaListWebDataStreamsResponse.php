<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListWebDataStreamsResponse extends \Google\Collection
{
  protected $collection_key = 'webDataStreams';
  
  public $nextPageToken;
  protected $webDataStreamsType = GoogleAnalyticsAdminV1alphaWebDataStream::class;
  protected $webDataStreamsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWebDataStreams($webDataStreams)
  {
    $this->webDataStreams = $webDataStreams;
  }
  
  public function getWebDataStreams()
  {
    return $this->webDataStreams;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListWebDataStreamsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListWebDataStreamsResponse');
