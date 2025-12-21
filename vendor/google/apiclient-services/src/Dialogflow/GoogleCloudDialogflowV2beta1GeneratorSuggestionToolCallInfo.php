<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1GeneratorSuggestionToolCallInfo extends \Google\Model
{
  protected $toolCallType = GoogleCloudDialogflowV2beta1ToolCall::class;
  protected $toolCallDataType = '';
  protected $toolCallResultType = GoogleCloudDialogflowV2beta1ToolCallResult::class;
  protected $toolCallResultDataType = '';

  
  public function setToolCall(GoogleCloudDialogflowV2beta1ToolCall $toolCall)
  {
    $this->toolCall = $toolCall;
  }
  
  public function getToolCall()
  {
    return $this->toolCall;
  }
  
  public function setToolCallResult(GoogleCloudDialogflowV2beta1ToolCallResult $toolCallResult)
  {
    $this->toolCallResult = $toolCallResult;
  }
  
  public function getToolCallResult()
  {
    return $this->toolCallResult;
  }
}


class_alias(GoogleCloudDialogflowV2beta1GeneratorSuggestionToolCallInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1GeneratorSuggestionToolCallInfo');
