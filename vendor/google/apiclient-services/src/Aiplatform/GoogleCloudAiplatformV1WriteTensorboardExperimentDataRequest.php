<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1WriteTensorboardExperimentDataRequest extends \Google\Collection
{
  protected $collection_key = 'writeRunDataRequests';
  protected $writeRunDataRequestsType = GoogleCloudAiplatformV1WriteTensorboardRunDataRequest::class;
  protected $writeRunDataRequestsDataType = 'array';

  
  public function setWriteRunDataRequests($writeRunDataRequests)
  {
    $this->writeRunDataRequests = $writeRunDataRequests;
  }
  
  public function getWriteRunDataRequests()
  {
    return $this->writeRunDataRequests;
  }
}


class_alias(GoogleCloudAiplatformV1WriteTensorboardExperimentDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1WriteTensorboardExperimentDataRequest');
