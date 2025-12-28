<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherCloudSingleResourceReference extends \Google\Model
{
  protected $amazonS3BucketType = GooglePrivacyDlpV2AmazonS3Bucket::class;
  protected $amazonS3BucketDataType = '';

  
  public function setAmazonS3Bucket(GooglePrivacyDlpV2AmazonS3Bucket $amazonS3Bucket)
  {
    $this->amazonS3Bucket = $amazonS3Bucket;
  }
  
  public function getAmazonS3Bucket()
  {
    return $this->amazonS3Bucket;
  }
}


class_alias(GooglePrivacyDlpV2OtherCloudSingleResourceReference::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherCloudSingleResourceReference');
