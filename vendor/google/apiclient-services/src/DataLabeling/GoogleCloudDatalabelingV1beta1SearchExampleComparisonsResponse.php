<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SearchExampleComparisonsResponse extends \Google\Collection
{
  protected $collection_key = 'exampleComparisons';
  protected $exampleComparisonsType = GoogleCloudDatalabelingV1beta1ExampleComparison::class;
  protected $exampleComparisonsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExampleComparisons($exampleComparisons)
  {
    $this->exampleComparisons = $exampleComparisons;
  }
  
  public function getExampleComparisons()
  {
    return $this->exampleComparisons;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1SearchExampleComparisonsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SearchExampleComparisonsResponse');
