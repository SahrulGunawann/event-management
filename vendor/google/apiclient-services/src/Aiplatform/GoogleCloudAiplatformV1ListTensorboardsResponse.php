<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTensorboardsResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboards';
  
  public $nextPageToken;
  protected $tensorboardsType = GoogleCloudAiplatformV1Tensorboard::class;
  protected $tensorboardsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTensorboards($tensorboards)
  {
    $this->tensorboards = $tensorboards;
  }
  
  public function getTensorboards()
  {
    return $this->tensorboards;
  }
}


class_alias(GoogleCloudAiplatformV1ListTensorboardsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTensorboardsResponse');
