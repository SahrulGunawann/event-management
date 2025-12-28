<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListExamplesResponse extends \Google\Collection
{
  protected $collection_key = 'examples';
  protected $examplesType = GoogleCloudDialogflowCxV3Example::class;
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


class_alias(GoogleCloudDialogflowCxV3ListExamplesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListExamplesResponse');
