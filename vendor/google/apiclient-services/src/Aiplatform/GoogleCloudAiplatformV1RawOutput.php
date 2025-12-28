<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RawOutput extends \Google\Collection
{
  protected $collection_key = 'rawOutput';
  
  public $rawOutput;

  
  public function setRawOutput($rawOutput)
  {
    $this->rawOutput = $rawOutput;
  }
  
  public function getRawOutput()
  {
    return $this->rawOutput;
  }
}


class_alias(GoogleCloudAiplatformV1RawOutput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RawOutput');
