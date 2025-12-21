<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1IntentTrainingPhrasePart extends \Google\Model
{
  
  public $parameterId;
  
  public $text;

  
  public function setParameterId($parameterId)
  {
    $this->parameterId = $parameterId;
  }
  
  public function getParameterId()
  {
    return $this->parameterId;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1IntentTrainingPhrasePart::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1IntentTrainingPhrasePart');
