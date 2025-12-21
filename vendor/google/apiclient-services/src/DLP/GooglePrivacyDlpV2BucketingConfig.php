<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BucketingConfig extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = GooglePrivacyDlpV2Bucket::class;
  protected $bucketsDataType = 'array';

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
}


class_alias(GooglePrivacyDlpV2BucketingConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2BucketingConfig');
