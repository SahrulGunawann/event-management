<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RestoreAgentRequestGitSource extends \Google\Model
{
  
  public $trackingBranch;

  
  public function setTrackingBranch($trackingBranch)
  {
    $this->trackingBranch = $trackingBranch;
  }
  
  public function getTrackingBranch()
  {
    return $this->trackingBranch;
  }
}


class_alias(GoogleCloudDialogflowCxV3RestoreAgentRequestGitSource::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RestoreAgentRequestGitSource');
