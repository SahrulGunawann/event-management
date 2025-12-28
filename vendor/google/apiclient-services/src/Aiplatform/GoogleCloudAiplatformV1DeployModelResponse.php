<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployModelResponse extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1DeployModelResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployModelResponse');
