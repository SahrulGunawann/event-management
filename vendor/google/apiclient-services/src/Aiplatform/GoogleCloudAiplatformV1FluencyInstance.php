<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FluencyInstance extends \Google\Model
{
  
  public $prediction;

  
  public function setPrediction($prediction)
  {
    $this->prediction = $prediction;
  }
  
  public function getPrediction()
  {
    return $this->prediction;
  }
}


class_alias(GoogleCloudAiplatformV1FluencyInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FluencyInstance');
