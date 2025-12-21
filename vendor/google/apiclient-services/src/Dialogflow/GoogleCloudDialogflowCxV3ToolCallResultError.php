<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolCallResultError extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3ToolCallResultError::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolCallResultError');
