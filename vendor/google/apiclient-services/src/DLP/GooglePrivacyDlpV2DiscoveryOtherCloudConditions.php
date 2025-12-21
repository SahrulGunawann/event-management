<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryOtherCloudConditions extends \Google\Model
{
  protected $amazonS3BucketConditionsType = GooglePrivacyDlpV2AmazonS3BucketConditions::class;
  protected $amazonS3BucketConditionsDataType = '';
  
  public $minAge;

  
  public function setAmazonS3BucketConditions(GooglePrivacyDlpV2AmazonS3BucketConditions $amazonS3BucketConditions)
  {
    $this->amazonS3BucketConditions = $amazonS3BucketConditions;
  }
  
  public function getAmazonS3BucketConditions()
  {
    return $this->amazonS3BucketConditions;
  }
  
  public function setMinAge($minAge)
  {
    $this->minAge = $minAge;
  }
  
  public function getMinAge()
  {
    return $this->minAge;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryOtherCloudConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryOtherCloudConditions');
