<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListExamplesResponse extends \Google\Collection
{
  protected $collection_key = 'examples';
  protected $examplesType = GoogleCloudDatalabelingV1beta1Example::class;
  protected $examplesDataType = 'array';
  
  public $nextPageToken;

  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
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


class_alias(GoogleCloudDatalabelingV1beta1ListExamplesResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListExamplesResponse');
