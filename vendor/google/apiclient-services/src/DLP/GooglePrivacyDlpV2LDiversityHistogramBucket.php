<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LDiversityHistogramBucket extends \Google\Collection
{
  protected $collection_key = 'bucketValues';
  
  public $bucketSize;
  
  public $bucketValueCount;
  protected $bucketValuesType = GooglePrivacyDlpV2LDiversityEquivalenceClass::class;
  protected $bucketValuesDataType = 'array';
  
  public $sensitiveValueFrequencyLowerBound;
  
  public $sensitiveValueFrequencyUpperBound;

  
  public function setBucketSize($bucketSize)
  {
    $this->bucketSize = $bucketSize;
  }
  
  public function getBucketSize()
  {
    return $this->bucketSize;
  }
  
  public function setBucketValueCount($bucketValueCount)
  {
    $this->bucketValueCount = $bucketValueCount;
  }
  
  public function getBucketValueCount()
  {
    return $this->bucketValueCount;
  }
  
  public function setBucketValues($bucketValues)
  {
    $this->bucketValues = $bucketValues;
  }
  
  public function getBucketValues()
  {
    return $this->bucketValues;
  }
  
  public function setSensitiveValueFrequencyLowerBound($sensitiveValueFrequencyLowerBound)
  {
    $this->sensitiveValueFrequencyLowerBound = $sensitiveValueFrequencyLowerBound;
  }
  
  public function getSensitiveValueFrequencyLowerBound()
  {
    return $this->sensitiveValueFrequencyLowerBound;
  }
  
  public function setSensitiveValueFrequencyUpperBound($sensitiveValueFrequencyUpperBound)
  {
    $this->sensitiveValueFrequencyUpperBound = $sensitiveValueFrequencyUpperBound;
  }
  
  public function getSensitiveValueFrequencyUpperBound()
  {
    return $this->sensitiveValueFrequencyUpperBound;
  }
}


class_alias(GooglePrivacyDlpV2LDiversityHistogramBucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2LDiversityHistogramBucket');
