<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UploadRagFileRequest extends \Google\Model
{
  protected $ragFileType = GoogleCloudAiplatformV1RagFile::class;
  protected $ragFileDataType = '';
  protected $uploadRagFileConfigType = GoogleCloudAiplatformV1UploadRagFileConfig::class;
  protected $uploadRagFileConfigDataType = '';

  
  public function setRagFile(GoogleCloudAiplatformV1RagFile $ragFile)
  {
    $this->ragFile = $ragFile;
  }
  
  public function getRagFile()
  {
    return $this->ragFile;
  }
  
  public function setUploadRagFileConfig(GoogleCloudAiplatformV1UploadRagFileConfig $uploadRagFileConfig)
  {
    $this->uploadRagFileConfig = $uploadRagFileConfig;
  }
  
  public function getUploadRagFileConfig()
  {
    return $this->uploadRagFileConfig;
  }
}


class_alias(GoogleCloudAiplatformV1UploadRagFileRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UploadRagFileRequest');
