<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListMeasurementProtocolSecretsResponse extends \Google\Collection
{
  protected $collection_key = 'measurementProtocolSecrets';
  protected $measurementProtocolSecretsType = GoogleAnalyticsAdminV1betaMeasurementProtocolSecret::class;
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


class_alias(GoogleAnalyticsAdminV1betaListMeasurementProtocolSecretsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListMeasurementProtocolSecretsResponse');
