<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTensorboardRunsResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboardRuns';
  
  public $nextPageToken;
  protected $tensorboardRunsType = GoogleCloudAiplatformV1TensorboardRun::class;
  protected $tensorboardRunsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTensorboardRuns($tensorboardRuns)
  {
    $this->tensorboardRuns = $tensorboardRuns;
  }
  
  public function getTensorboardRuns()
  {
    return $this->tensorboardRuns;
  }
}


class_alias(GoogleCloudAiplatformV1ListTensorboardRunsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTensorboardRunsResponse');
