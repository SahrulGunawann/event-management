<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaDataStreamIosAppStreamData extends \Google\Model
{
  
  public $bundleId;
  
  public $firebaseAppId;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setFirebaseAppId($firebaseAppId)
  {
    $this->firebaseAppId = $firebaseAppId;
  }
  
  public function getFirebaseAppId()
  {
    return $this->firebaseAppId;
  }
}


class_alias(GoogleAnalyticsAdminV1betaDataStreamIosAppStreamData::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaDataStreamIosAppStreamData');
