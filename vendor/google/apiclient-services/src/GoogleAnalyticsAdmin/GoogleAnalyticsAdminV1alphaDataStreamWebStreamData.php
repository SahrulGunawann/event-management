<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaDataStreamWebStreamData extends \Google\Model
{
  
  public $defaultUri;
  
  public $firebaseAppId;
  
  public $measurementId;

  
  public function setDefaultUri($defaultUri)
  {
    $this->defaultUri = $defaultUri;
  }
  
  public function getDefaultUri()
  {
    return $this->defaultUri;
  }
  
  public function setFirebaseAppId($firebaseAppId)
  {
    $this->firebaseAppId = $firebaseAppId;
  }
  
  public function getFirebaseAppId()
  {
    return $this->firebaseAppId;
  }
  
  public function setMeasurementId($measurementId)
  {
    $this->measurementId = $measurementId;
  }
  
  public function getMeasurementId()
  {
    return $this->measurementId;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaDataStreamWebStreamData::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaDataStreamWebStreamData');
