<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookInput extends \Google\Model
{
  
  public $precedingConversationSummary;

  
  public function setPrecedingConversationSummary($precedingConversationSummary)
  {
    $this->precedingConversationSummary = $precedingConversationSummary;
  }
  
  public function getPrecedingConversationSummary()
  {
    return $this->precedingConversationSummary;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookInput');
