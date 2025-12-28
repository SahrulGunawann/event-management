<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ResponseMessage extends \Google\Model
{
  
  public const RESPONSE_TYPE_RESPONSE_TYPE_UNSPECIFIED = 'RESPONSE_TYPE_UNSPECIFIED';
  
  public const RESPONSE_TYPE_ENTRY_PROMPT = 'ENTRY_PROMPT';
  
  public const RESPONSE_TYPE_PARAMETER_PROMPT = 'PARAMETER_PROMPT';
  
  public const RESPONSE_TYPE_HANDLER_PROMPT = 'HANDLER_PROMPT';
  
  public $channel;
  protected $conversationSuccessType = GoogleCloudDialogflowCxV3ResponseMessageConversationSuccess::class;
  protected $conversationSuccessDataType = '';
  protected $endInteractionType = GoogleCloudDialogflowCxV3ResponseMessageEndInteraction::class;
  protected $endInteractionDataType = '';
  protected $knowledgeInfoCardType = GoogleCloudDialogflowCxV3ResponseMessageKnowledgeInfoCard::class;
  protected $knowledgeInfoCardDataType = '';
  protected $liveAgentHandoffType = GoogleCloudDialogflowCxV3ResponseMessageLiveAgentHandoff::class;
  protected $liveAgentHandoffDataType = '';
  protected $mixedAudioType = GoogleCloudDialogflowCxV3ResponseMessageMixedAudio::class;
  protected $mixedAudioDataType = '';
  protected $outputAudioTextType = GoogleCloudDialogflowCxV3ResponseMessageOutputAudioText::class;
  protected $outputAudioTextDataType = '';
  
  public $payload;
  protected $playAudioType = GoogleCloudDialogflowCxV3ResponseMessagePlayAudio::class;
  protected $playAudioDataType = '';
  
  public $responseType;
  protected $telephonyTransferCallType = GoogleCloudDialogflowCxV3ResponseMessageTelephonyTransferCall::class;
  protected $telephonyTransferCallDataType = '';
  protected $textType = GoogleCloudDialogflowCxV3ResponseMessageText::class;
  protected $textDataType = '';
  protected $toolCallType = GoogleCloudDialogflowCxV3ToolCall::class;
  protected $toolCallDataType = '';

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setConversationSuccess(GoogleCloudDialogflowCxV3ResponseMessageConversationSuccess $conversationSuccess)
  {
    $this->conversationSuccess = $conversationSuccess;
  }
  
  public function getConversationSuccess()
  {
    return $this->conversationSuccess;
  }
  
  public function setEndInteraction(GoogleCloudDialogflowCxV3ResponseMessageEndInteraction $endInteraction)
  {
    $this->endInteraction = $endInteraction;
  }
  
  public function getEndInteraction()
  {
    return $this->endInteraction;
  }
  
  public function setKnowledgeInfoCard(GoogleCloudDialogflowCxV3ResponseMessageKnowledgeInfoCard $knowledgeInfoCard)
  {
    $this->knowledgeInfoCard = $knowledgeInfoCard;
  }
  
  public function getKnowledgeInfoCard()
  {
    return $this->knowledgeInfoCard;
  }
  
  public function setLiveAgentHandoff(GoogleCloudDialogflowCxV3ResponseMessageLiveAgentHandoff $liveAgentHandoff)
  {
    $this->liveAgentHandoff = $liveAgentHandoff;
  }
  
  public function getLiveAgentHandoff()
  {
    return $this->liveAgentHandoff;
  }
  
  public function setMixedAudio(GoogleCloudDialogflowCxV3ResponseMessageMixedAudio $mixedAudio)
  {
    $this->mixedAudio = $mixedAudio;
  }
  
  public function getMixedAudio()
  {
    return $this->mixedAudio;
  }
  
  public function setOutputAudioText(GoogleCloudDialogflowCxV3ResponseMessageOutputAudioText $outputAudioText)
  {
    $this->outputAudioText = $outputAudioText;
  }
  
  public function getOutputAudioText()
  {
    return $this->outputAudioText;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setPlayAudio(GoogleCloudDialogflowCxV3ResponseMessagePlayAudio $playAudio)
  {
    $this->playAudio = $playAudio;
  }
  
  public function getPlayAudio()
  {
    return $this->playAudio;
  }
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
  }
  
  public function setTelephonyTransferCall(GoogleCloudDialogflowCxV3ResponseMessageTelephonyTransferCall $telephonyTransferCall)
  {
    $this->telephonyTransferCall = $telephonyTransferCall;
  }
  
  public function getTelephonyTransferCall()
  {
    return $this->telephonyTransferCall;
  }
  
  public function setText(GoogleCloudDialogflowCxV3ResponseMessageText $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setToolCall(GoogleCloudDialogflowCxV3ToolCall $toolCall)
  {
    $this->toolCall = $toolCall;
  }
  
  public function getToolCall()
  {
    return $this->toolCall;
  }
}


class_alias(GoogleCloudDialogflowCxV3ResponseMessage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ResponseMessage');
