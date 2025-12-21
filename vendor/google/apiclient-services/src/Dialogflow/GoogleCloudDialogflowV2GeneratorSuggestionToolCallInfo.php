<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2GeneratorSuggestionToolCallInfo extends \Google\Model
{
  protected $toolCallType = GoogleCloudDialogflowV2ToolCall::class;
  protected $toolCallDataType = '';
  protected $toolCallResultType = GoogleCloudDialogflowV2ToolCallResult::class;
  protected $toolCallResultDataType = '';

  
  public function setToolCall(GoogleCloudDialogflowV2ToolCall $toolCall)
  {
    $this->toolCall = $toolCall;
  }
  
  public function getToolCall()
  {
    return $this->toolCall;
  }
  
  public function setToolCallResult(GoogleCloudDialogflowV2ToolCallResult $toolCallResult)
  {
    $this->toolCallResult = $toolCallResult;
  }
  
  public function getToolCallResult()
  {
    return $this->toolCallResult;
  }
}


class_alias(GoogleCloudDialogflowV2GeneratorSuggestionToolCallInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2GeneratorSuggestionToolCallInfo');
