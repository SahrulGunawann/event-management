<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployModelRequest extends \Google\Model
{
  protected $deployedModelType = GoogleCloudAiplatformV1DeployedModel::class;
  protected $deployedModelDataType = '';
  
  public $trafficSplit;

  
  public function setDeployedModel(GoogleCloudAiplatformV1DeployedModel $deployedModel)
  {
    $this->deployedModel = $deployedModel;
  }
  
  public function getDeployedModel()
  {
    return $this->deployedModel;
  }
  
  public function setTrafficSplit($trafficSplit)
  {
    $this->trafficSplit = $trafficSplit;
  }
  
  public function getTrafficSplit()
  {
    return $this->trafficSplit;
  }
}


class_alias(GoogleCloudAiplatformV1DeployModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployModelRequest');
