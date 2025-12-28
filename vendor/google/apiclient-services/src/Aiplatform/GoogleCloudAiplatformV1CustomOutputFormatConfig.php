<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomOutputFormatConfig extends \Google\Model
{
  
  public $returnRawOutput;

  
  public function setReturnRawOutput($returnRawOutput)
  {
    $this->returnRawOutput = $returnRawOutput;
  }
  
  public function getReturnRawOutput()
  {
    return $this->returnRawOutput;
  }
}


class_alias(GoogleCloudAiplatformV1CustomOutputFormatConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomOutputFormatConfig');
