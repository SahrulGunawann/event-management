<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AmazonS3BucketRegex extends \Google\Model
{
  protected $awsAccountRegexType = GooglePrivacyDlpV2AwsAccountRegex::class;
  protected $awsAccountRegexDataType = '';
  
  public $bucketNameRegex;

  
  public function setAwsAccountRegex(GooglePrivacyDlpV2AwsAccountRegex $awsAccountRegex)
  {
    $this->awsAccountRegex = $awsAccountRegex;
  }
  
  public function getAwsAccountRegex()
  {
    return $this->awsAccountRegex;
  }
  
  public function setBucketNameRegex($bucketNameRegex)
  {
    $this->bucketNameRegex = $bucketNameRegex;
  }
  
  public function getBucketNameRegex()
  {
    return $this->bucketNameRegex;
  }
}


class_alias(GooglePrivacyDlpV2AmazonS3BucketRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2AmazonS3BucketRegex');
