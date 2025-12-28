<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DirectRawPredictResponse extends \Google\Model
{
  
  public $output;

  
  public function setOutput($output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
}


class_alias(GoogleCloudAiplatformV1DirectRawPredictResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DirectRawPredictResponse');
