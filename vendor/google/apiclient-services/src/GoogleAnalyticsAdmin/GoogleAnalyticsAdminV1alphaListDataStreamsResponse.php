<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListDataStreamsResponse extends \Google\Collection
{
  protected $collection_key = 'dataStreams';
  protected $dataStreamsType = GoogleAnalyticsAdminV1alphaDataStream::class;
  protected $dataStreamsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataStreams($dataStreams)
  {
    $this->dataStreams = $dataStreams;
  }
  
  public function getDataStreams()
  {
    return $this->dataStreams;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListDataStreamsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListDataStreamsResponse');
