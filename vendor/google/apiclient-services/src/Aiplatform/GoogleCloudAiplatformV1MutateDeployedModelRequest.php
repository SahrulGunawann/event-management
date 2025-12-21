<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MutateDeployedModelRequest extends \Google\Model
{
  protected $deployedModelType = GoogleCloudAiplatformV1DeployedModel::class;
  protected $deployedModelDataType = '';
  
  public $updateMask;

  
  public function setDeployedModel(GoogleCloudAiplatformV1DeployedModel $deployedModel)
  {
    $this->deployedModel = $deployedModel;
  }
  
  public function getDeployedModel()
  {
    return $this->deployedModel;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudAiplatformV1MutateDeployedModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MutateDeployedModelRequest');
