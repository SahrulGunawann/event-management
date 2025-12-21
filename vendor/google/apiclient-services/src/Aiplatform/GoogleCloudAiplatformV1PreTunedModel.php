<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PreTunedModel extends \Google\Model
{
  
  public $baseModel;
  
  public $checkpointId;
  
  public $tunedModelName;

  
  public function setBaseModel($baseModel)
  {
    $this->baseModel = $baseModel;
  }
  
  public function getBaseModel()
  {
    return $this->baseModel;
  }
  
  public function setCheckpointId($checkpointId)
  {
    $this->checkpointId = $checkpointId;
  }
  
  public function getCheckpointId()
  {
    return $this->checkpointId;
  }
  
  public function setTunedModelName($tunedModelName)
  {
    $this->tunedModelName = $tunedModelName;
  }
  
  public function getTunedModelName()
  {
    return $this->tunedModelName;
  }
}


class_alias(GoogleCloudAiplatformV1PreTunedModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PreTunedModel');
