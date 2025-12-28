<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportAgentRequestGitDestination extends \Google\Model
{
  
  public $commitMessage;
  
  public $trackingBranch;

  
  public function setCommitMessage($commitMessage)
  {
    $this->commitMessage = $commitMessage;
  }
  
  public function getCommitMessage()
  {
    return $this->commitMessage;
  }
  
  public function setTrackingBranch($trackingBranch)
  {
    $this->trackingBranch = $trackingBranch;
  }
  
  public function getTrackingBranch()
  {
    return $this->trackingBranch;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportAgentRequestGitDestination::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportAgentRequestGitDestination');
