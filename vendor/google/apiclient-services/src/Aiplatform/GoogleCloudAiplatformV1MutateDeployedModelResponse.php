<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MutateDeployedModelResponse extends \Google\Model
{
  protected $deployedModelType = GoogleCloudAiplatformV1DeployedModel::class;
  protected $deployedModelDataType = '';

  
  public function setDeployedModel(GoogleCloudAiplatformV1DeployedModel $deployedModel)
  {
    $this->deployedModel = $deployedModel;
  }
  
  public function getDeployedModel()
  {
    return $this->deployedModel;
  }
}


class_alias(GoogleCloudAiplatformV1MutateDeployedModelResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MutateDeployedModelResponse');
