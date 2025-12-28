<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchCreateFeaturesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleCloudAiplatformV1CreateFeatureRequest::class;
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


class_alias(GoogleCloudAiplatformV1BatchCreateFeaturesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchCreateFeaturesRequest');
