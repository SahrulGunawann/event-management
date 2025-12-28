<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExactMatchInstance extends \Google\Model
{
  
  public $prediction;
  
  public $reference;

  
  public function setPrediction($prediction)
  {
    $this->prediction = $prediction;
  }
  
  public function getPrediction()
  {
    return $this->prediction;
  }
  
  public function setReference($reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(GoogleCloudAiplatformV1ExactMatchInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExactMatchInstance');
