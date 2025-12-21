<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KMapEstimationHistogramBucket extends \Google\Collection
{
  protected $collection_key = 'bucketValues';
  
  public $bucketSize;
  
  public $bucketValueCount;
  protected $bucketValuesType = GooglePrivacyDlpV2KMapEstimationQuasiIdValues::class;
  protected $bucketValuesDataType = 'array';
  
  public $maxAnonymity;
  
  public $minAnonymity;

  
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
  
  public function setMaxAnonymity($maxAnonymity)
  {
    $this->maxAnonymity = $maxAnonymity;
  }
  
  public function getMaxAnonymity()
  {
    return $this->maxAnonymity;
  }
  
  public function setMinAnonymity($minAnonymity)
  {
    $this->minAnonymity = $minAnonymity;
  }
  
  public function getMinAnonymity()
  {
    return $this->minAnonymity;
  }
}


class_alias(GooglePrivacyDlpV2KMapEstimationHistogramBucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2KMapEstimationHistogramBucket');
