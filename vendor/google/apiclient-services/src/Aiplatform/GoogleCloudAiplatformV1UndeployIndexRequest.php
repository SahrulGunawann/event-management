<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UndeployIndexRequest extends \Google\Model
{
  
  public $deployedIndexId;

  
  public function setDeployedIndexId($deployedIndexId)
  {
    $this->deployedIndexId = $deployedIndexId;
  }
  
  public function getDeployedIndexId()
  {
    return $this->deployedIndexId;
  }
}


class_alias(GoogleCloudAiplatformV1UndeployIndexRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UndeployIndexRequest');
