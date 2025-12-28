<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ConversationEvent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CONVERSATION_STARTED = 'CONVERSATION_STARTED';
  
  public const TYPE_CONVERSATION_FINISHED = 'CONVERSATION_FINISHED';
  
  public const TYPE_HUMAN_INTERVENTION_NEEDED = 'HUMAN_INTERVENTION_NEEDED';
  
  public const TYPE_NEW_MESSAGE = 'NEW_MESSAGE';
  
  public const TYPE_NEW_RECOGNITION_RESULT = 'NEW_RECOGNITION_RESULT';
  
  public const TYPE_UNRECOVERABLE_ERROR = 'UNRECOVERABLE_ERROR';
  
  public $conversation;
  protected $errorStatusType = GoogleRpcStatus::class;
  protected $errorStatusDataType = '';
  protected $newMessagePayloadType = GoogleCloudDialogflowV2beta1Message::class;
  protected $newMessagePayloadDataType = '';
  protected $newRecognitionResultPayloadType = GoogleCloudDialogflowV2beta1StreamingRecognitionResult::class;
  protected $newRecognitionResultPayloadDataType = '';
  
  public $type;

  
  public function setConversation($conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setErrorStatus(GoogleRpcStatus $errorStatus)
  {
    $this->errorStatus = $errorStatus;
  }
  
  public function getErrorStatus()
  {
    return $this->errorStatus;
  }
  
  public function setNewMessagePayload(GoogleCloudDialogflowV2beta1Message $newMessagePayload)
  {
    $this->newMessagePayload = $newMessagePayload;
  }
  
  public function getNewMessagePayload()
  {
    return $this->newMessagePayload;
  }
  
  public function setNewRecognitionResultPayload(GoogleCloudDialogflowV2beta1StreamingRecognitionResult $newRecognitionResultPayload)
  {
    $this->newRecognitionResultPayload = $newRecognitionResultPayload;
  }
  
  public function getNewRecognitionResultPayload()
  {
    return $this->newRecognitionResultPayload;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ConversationEvent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ConversationEvent');
