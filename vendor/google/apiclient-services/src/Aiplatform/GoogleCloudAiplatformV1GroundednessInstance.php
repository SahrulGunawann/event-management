<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundednessInstance extends \Google\Model
{
  
  public $context;
  
  public $prediction;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setPrediction($prediction)
  {
    $this->prediction = $prediction;
  }
  
  public function getPrediction()
  {
    return $this->prediction;
  }
}


class_alias(GoogleCloudAiplatformV1GroundednessInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundednessInstance');
