<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTensorboardExperimentsResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboardExperiments';
  
  public $nextPageToken;
  protected $tensorboardExperimentsType = GoogleCloudAiplatformV1TensorboardExperiment::class;
  protected $tensorboardExperimentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTensorboardExperiments($tensorboardExperiments)
  {
    $this->tensorboardExperiments = $tensorboardExperiments;
  }
  
  public function getTensorboardExperiments()
  {
    return $this->tensorboardExperiments;
  }
}


class_alias(GoogleCloudAiplatformV1ListTensorboardExperimentsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTensorboardExperimentsResponse');
