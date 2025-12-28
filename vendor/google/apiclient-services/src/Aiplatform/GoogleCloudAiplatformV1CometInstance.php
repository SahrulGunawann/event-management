<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CometInstance extends \Google\Model
{
  
  public $prediction;
  
  public $reference;
  
  public $source;

  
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
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudAiplatformV1CometInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CometInstance');
