<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInstance extends \Google\Model
{
  
  public $context;
  
  public $instruction;
  
  public $prediction;
  
  public $reference;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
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
  
  public function setReference($reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInstance');
