<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeltaPresenceEstimationHistogramBucket extends \Google\Collection
{
  protected $collection_key = 'bucketValues';
  
  public $bucketSize;
  
  public $bucketValueCount;
  protected $bucketValuesType = GooglePrivacyDlpV2DeltaPresenceEstimationQuasiIdValues::class;
  protected $bucketValuesDataType = 'array';
  
  public $maxProbability;
  
  public $minProbability;

  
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
  public function setMaxProbability($maxProbability)
  {
    $this->maxProbability = $maxProbability;
  }
  public function getMaxProbability()
  {
    return $this->maxProbability;
  }
  public function setMinProbability($minProbability)
  {
    $this->minProbability = $minProbability;
  }
  public function getMinProbability()
  {
    return $this->minProbability;
  }
}


class_alias(GooglePrivacyDlpV2DeltaPresenceEstimationHistogramBucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeltaPresenceEstimationHistogramBucket');
