<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentSuggestion extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $intentV2;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIntentV2($intentV2)
  {
    $this->intentV2 = $intentV2;
  }
  
  public function getIntentV2()
  {
    return $this->intentV2;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentSuggestion');
