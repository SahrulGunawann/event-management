<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CategoricalStatsHistogramBucket extends \Google\Collection
{
  protected $collection_key = 'bucketValues';
  
  public $bucketSize;
  
  public $bucketValueCount;
  protected $bucketValuesType = GooglePrivacyDlpV2ValueFrequency::class;
  protected $bucketValuesDataType = 'array';
  
  public $valueFrequencyLowerBound;
  
  public $valueFrequencyUpperBound;

  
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
  
  public function setValueFrequencyLowerBound($valueFrequencyLowerBound)
  {
    $this->valueFrequencyLowerBound = $valueFrequencyLowerBound;
  }
  
  public function getValueFrequencyLowerBound()
  {
    return $this->valueFrequencyLowerBound;
  }
  
  public function setValueFrequencyUpperBound($valueFrequencyUpperBound)
  {
    $this->valueFrequencyUpperBound = $valueFrequencyUpperBound;
  }
  
  public function getValueFrequencyUpperBound()
  {
    return $this->valueFrequencyUpperBound;
  }
}


class_alias(GooglePrivacyDlpV2CategoricalStatsHistogramBucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2CategoricalStatsHistogramBucket');
