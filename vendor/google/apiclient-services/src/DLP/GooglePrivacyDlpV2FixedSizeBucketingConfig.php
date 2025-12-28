<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FixedSizeBucketingConfig extends \Google\Model
{
  
  public $bucketSize;
  protected $lowerBoundType = GooglePrivacyDlpV2Value::class;
  protected $lowerBoundDataType = '';
  protected $upperBoundType = GooglePrivacyDlpV2Value::class;
  protected $upperBoundDataType = '';

  public function setBucketSize($bucketSize)
  {
    $this->bucketSize = $bucketSize;
  }
  public function getBucketSize()
  {
    return $this->bucketSize;
  }
  
  public function setLowerBound(GooglePrivacyDlpV2Value $lowerBound)
  {
    $this->lowerBound = $lowerBound;
  }
  
  public function getLowerBound()
  {
    return $this->lowerBound;
  }
  
  public function setUpperBound(GooglePrivacyDlpV2Value $upperBound)
  {
    $this->upperBound = $upperBound;
  }
  
  public function getUpperBound()
  {
    return $this->upperBound;
  }
}


class_alias(GooglePrivacyDlpV2FixedSizeBucketingConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2FixedSizeBucketingConfig');
