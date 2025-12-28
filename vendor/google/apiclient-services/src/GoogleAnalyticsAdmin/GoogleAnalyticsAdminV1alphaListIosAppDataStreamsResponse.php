<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListIosAppDataStreamsResponse extends \Google\Collection
{
  protected $collection_key = 'iosAppDataStreams';
  protected $iosAppDataStreamsType = GoogleAnalyticsAdminV1alphaIosAppDataStream::class;
  protected $iosAppDataStreamsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIosAppDataStreams($iosAppDataStreams)
  {
    $this->iosAppDataStreams = $iosAppDataStreams;
  }
  
  public function getIosAppDataStreams()
  {
    return $this->iosAppDataStreams;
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


class_alias(GoogleAnalyticsAdminV1alphaListIosAppDataStreamsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListIosAppDataStreamsResponse');
