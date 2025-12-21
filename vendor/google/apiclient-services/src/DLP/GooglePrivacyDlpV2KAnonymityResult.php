<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KAnonymityResult extends \Google\Collection
{
  protected $collection_key = 'equivalenceClassHistogramBuckets';
  protected $equivalenceClassHistogramBucketsType = GooglePrivacyDlpV2KAnonymityHistogramBucket::class;
  protected $equivalenceClassHistogramBucketsDataType = 'array';

  
  public function setEquivalenceClassHistogramBuckets($equivalenceClassHistogramBuckets)
  {
    $this->equivalenceClassHistogramBuckets = $equivalenceClassHistogramBuckets;
  }
  
  public function getEquivalenceClassHistogramBuckets()
  {
    return $this->equivalenceClassHistogramBuckets;
  }
}


class_alias(GooglePrivacyDlpV2KAnonymityResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2KAnonymityResult');
