<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentFollowupIntentInfo extends \Google\Model
{
  
  public $followupIntentName;
  
  public $parentFollowupIntentName;

  
  public function setFollowupIntentName($followupIntentName)
  {
    $this->followupIntentName = $followupIntentName;
  }
  
  public function getFollowupIntentName()
  {
    return $this->followupIntentName;
  }
  
  public function setParentFollowupIntentName($parentFollowupIntentName)
  {
    $this->parentFollowupIntentName = $parentFollowupIntentName;
  }
  
  public function getParentFollowupIntentName()
  {
    return $this->parentFollowupIntentName;
  }
}


class_alias(GoogleCloudDialogflowV2IntentFollowupIntentInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentFollowupIntentInfo');
