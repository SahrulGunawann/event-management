<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTrainingPipelinesResponse extends \Google\Collection
{
  protected $collection_key = 'trainingPipelines';
  
  public $nextPageToken;
  protected $trainingPipelinesType = GoogleCloudAiplatformV1TrainingPipeline::class;
  protected $trainingPipelinesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTrainingPipelines($trainingPipelines)
  {
    $this->trainingPipelines = $trainingPipelines;
  }
  
  public function getTrainingPipelines()
  {
    return $this->trainingPipelines;
  }
}


class_alias(GoogleCloudAiplatformV1ListTrainingPipelinesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTrainingPipelinesResponse');
