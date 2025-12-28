<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportDataRequest extends \Google\Model
{
  protected $exportConfigType = GoogleCloudAiplatformV1ExportDataConfig::class;
  protected $exportConfigDataType = '';

  
  public function setExportConfig(GoogleCloudAiplatformV1ExportDataConfig $exportConfig)
  {
    $this->exportConfig = $exportConfig;
  }
  
  public function getExportConfig()
  {
    return $this->exportConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ExportDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportDataRequest');
