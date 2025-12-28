<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchCreateTensorboardRunsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleCloudAiplatformV1CreateTensorboardRunRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleCloudAiplatformV1BatchCreateTensorboardRunsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchCreateTensorboardRunsRequest');
