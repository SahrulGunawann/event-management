<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentAnswerFeedbackSettings extends \Google\Model
{
  
  public $enableAnswerFeedback;

  
  public function setEnableAnswerFeedback($enableAnswerFeedback)
  {
    $this->enableAnswerFeedback = $enableAnswerFeedback;
  }
  
  public function getEnableAnswerFeedback()
  {
    return $this->enableAnswerFeedback;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentAnswerFeedbackSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentAnswerFeedbackSettings');
