<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UploadRagFileConfig extends \Google\Model
{
  protected $ragFileTransformationConfigType = GoogleCloudAiplatformV1RagFileTransformationConfig::class;
  protected $ragFileTransformationConfigDataType = '';

  
  public function setRagFileTransformationConfig(GoogleCloudAiplatformV1RagFileTransformationConfig $ragFileTransformationConfig)
  {
    $this->ragFileTransformationConfig = $ragFileTransformationConfig;
  }
  
  public function getRagFileTransformationConfig()
  {
    return $this->ragFileTransformationConfig;
  }
}


class_alias(GoogleCloudAiplatformV1UploadRagFileConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UploadRagFileConfig');
