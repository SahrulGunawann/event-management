<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MutateDeployedIndexResponse extends \Google\Model
{
  protected $deployedIndexType = GoogleCloudAiplatformV1DeployedIndex::class;
  protected $deployedIndexDataType = '';

  
  public function setDeployedIndex(GoogleCloudAiplatformV1DeployedIndex $deployedIndex)
  {
    $this->deployedIndex = $deployedIndex;
  }
  
  public function getDeployedIndex()
  {
    return $this->deployedIndex;
  }
}


class_alias(GoogleCloudAiplatformV1MutateDeployedIndexResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MutateDeployedIndexResponse');
