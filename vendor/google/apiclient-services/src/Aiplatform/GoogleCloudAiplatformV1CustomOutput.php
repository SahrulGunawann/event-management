<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomOutput extends \Google\Model
{
  protected $rawOutputsType = GoogleCloudAiplatformV1RawOutput::class;
  protected $rawOutputsDataType = '';

  
  public function setRawOutputs(GoogleCloudAiplatformV1RawOutput $rawOutputs)
  {
    $this->rawOutputs = $rawOutputs;
  }
  
  public function getRawOutputs()
  {
    return $this->rawOutputs;
  }
}


class_alias(GoogleCloudAiplatformV1CustomOutput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomOutput');
