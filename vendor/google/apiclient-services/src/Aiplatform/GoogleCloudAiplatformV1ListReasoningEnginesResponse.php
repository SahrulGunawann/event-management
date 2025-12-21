<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListReasoningEnginesResponse extends \Google\Collection
{
  protected $collection_key = 'reasoningEngines';
  
  public $nextPageToken;
  protected $reasoningEnginesType = GoogleCloudAiplatformV1ReasoningEngine::class;
  protected $reasoningEnginesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReasoningEngines($reasoningEngines)
  {
    $this->reasoningEngines = $reasoningEngines;
  }
  
  public function getReasoningEngines()
  {
    return $this->reasoningEngines;
  }
}


class_alias(GoogleCloudAiplatformV1ListReasoningEnginesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListReasoningEnginesResponse');
