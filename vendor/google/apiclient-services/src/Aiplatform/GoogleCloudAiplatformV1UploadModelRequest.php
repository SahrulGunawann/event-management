<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UploadModelRequest extends \Google\Model
{
  protected $modelType = GoogleCloudAiplatformV1Model::class;
  protected $modelDataType = '';
  
  public $modelId;
  
  public $parentModel;
  
  public $serviceAccount;

  
  public function setModel(GoogleCloudAiplatformV1Model $model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setParentModel($parentModel)
  {
    $this->parentModel = $parentModel;
  }
  
  public function getParentModel()
  {
    return $this->parentModel;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudAiplatformV1UploadModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UploadModelRequest');
