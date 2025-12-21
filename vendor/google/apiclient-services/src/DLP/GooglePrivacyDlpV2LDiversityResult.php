<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LDiversityResult extends \Google\Collection
{
  protected $collection_key = 'sensitiveValueFrequencyHistogramBuckets';
  protected $sensitiveValueFrequencyHistogramBucketsType = GooglePrivacyDlpV2LDiversityHistogramBucket::class;
  protected $sensitiveValueFrequencyHistogramBucketsDataType = 'array';

  
  public function setSensitiveValueFrequencyHistogramBuckets($sensitiveValueFrequencyHistogramBuckets)
  {
    $this->sensitiveValueFrequencyHistogramBuckets = $sensitiveValueFrequencyHistogramBuckets;
  }
  
  public function getSensitiveValueFrequencyHistogramBuckets()
  {
    return $this->sensitiveValueFrequencyHistogramBuckets;
  }
}


class_alias(GooglePrivacyDlpV2LDiversityResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2LDiversityResult');
