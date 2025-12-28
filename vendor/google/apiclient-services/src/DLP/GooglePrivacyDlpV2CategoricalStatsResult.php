<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CategoricalStatsResult extends \Google\Collection
{
  protected $collection_key = 'valueFrequencyHistogramBuckets';
  protected $valueFrequencyHistogramBucketsType = GooglePrivacyDlpV2CategoricalStatsHistogramBucket::class;
  protected $valueFrequencyHistogramBucketsDataType = 'array';

  
  public function setValueFrequencyHistogramBuckets($valueFrequencyHistogramBuckets)
  {
    $this->valueFrequencyHistogramBuckets = $valueFrequencyHistogramBuckets;
  }
  
  public function getValueFrequencyHistogramBuckets()
  {
    return $this->valueFrequencyHistogramBuckets;
  }
}


class_alias(GooglePrivacyDlpV2CategoricalStatsResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2CategoricalStatsResult');
