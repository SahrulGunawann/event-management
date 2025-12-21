<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListAndroidAppDataStreamsResponse extends \Google\Collection
{
  protected $collection_key = 'androidAppDataStreams';
  protected $androidAppDataStreamsType = GoogleAnalyticsAdminV1alphaAndroidAppDataStream::class;
  protected $androidAppDataStreamsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAndroidAppDataStreams($androidAppDataStreams)
  {
    $this->androidAppDataStreams = $androidAppDataStreams;
  }
  
  public function getAndroidAppDataStreams()
  {
    return $this->androidAppDataStreams;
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


class_alias(GoogleAnalyticsAdminV1alphaListAndroidAppDataStreamsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListAndroidAppDataStreamsResponse');
