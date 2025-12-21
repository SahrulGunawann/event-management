<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3IntentInput extends \Google\Model
{
  
  public $intent;

  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
}


class_alias(GoogleCloudDialogflowCxV3IntentInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3IntentInput');
