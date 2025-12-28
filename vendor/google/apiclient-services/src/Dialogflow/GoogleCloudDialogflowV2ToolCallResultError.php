<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ToolCallResultError extends \Google\Model
{
  
  public $message;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudDialogflowV2ToolCallResultError::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ToolCallResultError');
