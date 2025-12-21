<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RestorePlaybookVersionResponse extends \Google\Model
{
  protected $playbookType = GoogleCloudDialogflowCxV3Playbook::class;
  protected $playbookDataType = '';

  
  public function setPlaybook(GoogleCloudDialogflowCxV3Playbook $playbook)
  {
    $this->playbook = $playbook;
  }
  
  public function getPlaybook()
  {
    return $this->playbook;
  }
}


class_alias(GoogleCloudDialogflowCxV3RestorePlaybookVersionResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RestorePlaybookVersionResponse');
