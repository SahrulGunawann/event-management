<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KAnonymityHistogramBucket extends \Google\Collection
{
  protected $collection_key = 'bucketValues';
  
  public $bucketSize;
  
  public $bucketValueCount;
  protected $bucketValuesType = GooglePrivacyDlpV2KAnonymityEquivalenceClass::class;
  protected $bucketValuesDataType = 'array';
  
  public $equivalenceClassSizeLowerBound;
  
  public $equivalenceClassSizeUpperBound;

  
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
  
  public function setEquivalenceClassSizeLowerBound($equivalenceClassSizeLowerBound)
  {
    $this->equivalenceClassSizeLowerBound = $equivalenceClassSizeLowerBound;
  }
  
  public function getEquivalenceClassSizeLowerBound()
  {
    return $this->equivalenceClassSizeLowerBound;
  }
  
  public function setEquivalenceClassSizeUpperBound($equivalenceClassSizeUpperBound)
  {
    $this->equivalenceClassSizeUpperBound = $equivalenceClassSizeUpperBound;
  }
  
  public function getEquivalenceClassSizeUpperBound()
  {
    return $this->equivalenceClassSizeUpperBound;
  }
}


class_alias(GooglePrivacyDlpV2KAnonymityHistogramBucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2KAnonymityHistogramBucket');
