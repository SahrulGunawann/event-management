<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherCloudResourceRegex extends \Google\Model
{
  protected $amazonS3BucketRegexType = GooglePrivacyDlpV2AmazonS3BucketRegex::class;
  protected $amazonS3BucketRegexDataType = '';

  
  public function setAmazonS3BucketRegex(GooglePrivacyDlpV2AmazonS3BucketRegex $amazonS3BucketRegex)
  {
    $this->amazonS3BucketRegex = $amazonS3BucketRegex;
  }
  
  public function getAmazonS3BucketRegex()
  {
    return $this->amazonS3BucketRegex;
  }
}


class_alias(GooglePrivacyDlpV2OtherCloudResourceRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherCloudResourceRegex');
