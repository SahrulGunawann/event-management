<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportModelRequest extends \Google\Model
{
  protected $outputConfigType = GoogleCloudAiplatformV1ExportModelRequestOutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(GoogleCloudAiplatformV1ExportModelRequestOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ExportModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportModelRequest');
