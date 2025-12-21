<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1Message extends \Google\Collection
{
  
  public const PARTICIPANT_ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const PARTICIPANT_ROLE_HUMAN_AGENT = 'HUMAN_AGENT';
  
  public const PARTICIPANT_ROLE_AUTOMATED_AGENT = 'AUTOMATED_AGENT';
  
  public const PARTICIPANT_ROLE_END_USER = 'END_USER';
  protected $collection_key = 'responseMessages';
  
  public $content;
  
  public $createTime;
  
  public $languageCode;
  protected $messageAnnotationType = GoogleCloudDialogflowV2beta1MessageAnnotation::class;
  protected $messageAnnotationDataType = '';
  
  public $name;
  
  public $participant;
  
  public $participantRole;
  protected $responseMessagesType = GoogleCloudDialogflowV2beta1ResponseMessage::class;
  protected $responseMessagesDataType = 'array';
  
  public $sendTime;
  protected $sentimentAnalysisType = GoogleCloudDialogflowV2beta1SentimentAnalysisResult::class;
  protected $sentimentAnalysisDataType = '';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMessageAnnotation(GoogleCloudDialogflowV2beta1MessageAnnotation $messageAnnotation)
  {
    $this->messageAnnotation = $messageAnnotation;
  }
  
  public function getMessageAnnotation()
  {
    return $this->messageAnnotation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParticipant($participant)
  {
    $this->participant = $participant;
  }
  
  public function getParticipant()
  {
    return $this->participant;
  }
  
  public function setParticipantRole($participantRole)
  {
    $this->participantRole = $participantRole;
  }
  
  public function getParticipantRole()
  {
    return $this->participantRole;
  }
  
  public function setResponseMessages($responseMessages)
  {
    $this->responseMessages = $responseMessages;
  }
  
  public function getResponseMessages()
  {
    return $this->responseMessages;
  }
  
  public function setSendTime($sendTime)
  {
    $this->sendTime = $sendTime;
  }
  
  public function getSendTime()
  {
    return $this->sendTime;
  }
  
  public function setSentimentAnalysis(GoogleCloudDialogflowV2beta1SentimentAnalysisResult $sentimentAnalysis)
  {
    $this->sentimentAnalysis = $sentimentAnalysis;
  }
  
  public function getSentimentAnalysis()
  {
    return $this->sentimentAnalysis;
  }
}


class_alias(GoogleCloudDialogflowV2beta1Message::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1Message');
