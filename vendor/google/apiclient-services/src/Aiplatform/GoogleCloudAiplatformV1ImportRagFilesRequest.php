<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportRagFilesRequest extends \Google\Model
{
  protected $importRagFilesConfigType = GoogleCloudAiplatformV1ImportRagFilesConfig::class;
  protected $importRagFilesConfigDataType = '';

  
  public function setImportRagFilesConfig(GoogleCloudAiplatformV1ImportRagFilesConfig $importRagFilesConfig)
  {
    $this->importRagFilesConfig = $importRagFilesConfig;
  }
  
  public function getImportRagFilesConfig()
  {
    return $this->importRagFilesConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ImportRagFilesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportRagFilesRequest');
