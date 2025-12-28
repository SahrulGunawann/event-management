<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CopyModelRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $modelId;
  
  public $parentModel;
  
  public $sourceModel;

  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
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
  
  public function setSourceModel($sourceModel)
  {
    $this->sourceModel = $sourceModel;
  }
  
  public function getSourceModel()
  {
    return $this->sourceModel;
  }
}


class_alias(GoogleCloudAiplatformV1CopyModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CopyModelRequest');
