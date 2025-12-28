<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetricxInstance extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1MetricxInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetricxInstance');
