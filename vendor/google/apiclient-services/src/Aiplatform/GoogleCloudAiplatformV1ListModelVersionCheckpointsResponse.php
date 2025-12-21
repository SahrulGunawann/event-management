<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListModelVersionCheckpointsResponse extends \Google\Collection
{
  protected $collection_key = 'checkpoints';
  protected $checkpointsType = GoogleCloudAiplatformV1ModelVersionCheckpoint::class;
  protected $checkpointsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCheckpoints($checkpoints)
  {
    $this->checkpoints = $checkpoints;
  }
  
  public function getCheckpoints()
  {
    return $this->checkpoints;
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


class_alias(GoogleCloudAiplatformV1ListModelVersionCheckpointsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListModelVersionCheckpointsResponse');
