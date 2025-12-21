<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation extends \Google\Model
{
  protected $awsLocationType = GooglePrivacyDlpV2AwsDiscoveryStartingLocation::class;
  protected $awsLocationDataType = '';

  
  public function setAwsLocation(GooglePrivacyDlpV2AwsDiscoveryStartingLocation $awsLocation)
  {
    $this->awsLocation = $awsLocation;
  }
  
  public function getAwsLocation()
  {
    return $this->awsLocation;
  }
}


class_alias(GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation');
