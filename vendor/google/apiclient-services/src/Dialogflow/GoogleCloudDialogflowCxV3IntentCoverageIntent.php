<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3IntentCoverageIntent extends \Google\Model
{
  
  public $covered;
  
  public $intent;

  
  public function setCovered($covered)
  {
    $this->covered = $covered;
  }
  
  public function getCovered()
  {
    return $this->covered;
  }
  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
}


class_alias(GoogleCloudDialogflowCxV3IntentCoverageIntent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3IntentCoverageIntent');
