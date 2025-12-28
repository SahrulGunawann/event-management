<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FulfillmentInstance extends \Google\Model
{
  
  public $instruction;
  
  public $prediction;

  
  public function setInstruction($instruction)
  {
    $this->instruction = $instruction;
  }
  
  public function getInstruction()
  {
    return $this->instruction;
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


class_alias(GoogleCloudAiplatformV1FulfillmentInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FulfillmentInstance');
