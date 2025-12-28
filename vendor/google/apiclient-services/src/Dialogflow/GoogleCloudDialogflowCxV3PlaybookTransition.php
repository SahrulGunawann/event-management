<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookTransition extends \Google\Model
{
  
  public $displayName;
  
  public $playbook;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPlaybook($playbook)
  {
    $this->playbook = $playbook;
  }
  
  public function getPlaybook()
  {
    return $this->playbook;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookTransition::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookTransition');
