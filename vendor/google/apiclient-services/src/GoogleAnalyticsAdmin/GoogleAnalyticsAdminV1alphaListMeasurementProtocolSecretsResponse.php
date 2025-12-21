<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListMeasurementProtocolSecretsResponse extends \Google\Collection
{
  protected $collection_key = 'measurementProtocolSecrets';
  protected $measurementProtocolSecretsType = GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret::class;
  protected $measurementProtocolSecretsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMeasurementProtocolSecrets($measurementProtocolSecrets)
  {
    $this->measurementProtocolSecrets = $measurementProtocolSecrets;
  }
  
  public function getMeasurementProtocolSecrets()
  {
    return $this->measurementProtocolSecrets;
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


class_alias(GoogleAnalyticsAdminV1alphaListMeasurementProtocolSecretsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListMeasurementProtocolSecretsResponse');
