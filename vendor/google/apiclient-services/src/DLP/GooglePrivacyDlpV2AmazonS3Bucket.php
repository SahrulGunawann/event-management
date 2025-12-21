<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AmazonS3Bucket extends \Google\Model
{
  protected $awsAccountType = GooglePrivacyDlpV2AwsAccount::class;
  protected $awsAccountDataType = '';
  
  public $bucketName;

  
  public function setAwsAccount(GooglePrivacyDlpV2AwsAccount $awsAccount)
  {
    $this->awsAccount = $awsAccount;
  }
  
  public function getAwsAccount()
  {
    return $this->awsAccount;
  }
  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
}


class_alias(GooglePrivacyDlpV2AmazonS3Bucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2AmazonS3Bucket');
