<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1RuntimeAnnotation extends \Google\Model
{
  
  public $annotationId;
  protected $answerFeedbackType = GoogleCloudContactcenterinsightsV1AnswerFeedback::class;
  protected $answerFeedbackDataType = '';
  protected $articleSuggestionType = GoogleCloudContactcenterinsightsV1ArticleSuggestionData::class;
  protected $articleSuggestionDataType = '';
  protected $conversationSummarizationSuggestionType = GoogleCloudContactcenterinsightsV1ConversationSummarizationSuggestionData::class;
  protected $conversationSummarizationSuggestionDataType = '';
  
  public $createTime;
  protected $dialogflowInteractionType = GoogleCloudContactcenterinsightsV1DialogflowInteractionData::class;
  protected $dialogflowInteractionDataType = '';
  protected $endBoundaryType = GoogleCloudContactcenterinsightsV1AnnotationBoundary::class;
  protected $endBoundaryDataType = '';
  protected $faqAnswerType = GoogleCloudContactcenterinsightsV1FaqAnswerData::class;
  protected $faqAnswerDataType = '';
  protected $smartComposeSuggestionType = GoogleCloudContactcenterinsightsV1SmartComposeSuggestionData::class;
  protected $smartComposeSuggestionDataType = '';
  protected $smartReplyType = GoogleCloudContactcenterinsightsV1SmartReplyData::class;
  protected $smartReplyDataType = '';
  protected $startBoundaryType = GoogleCloudContactcenterinsightsV1AnnotationBoundary::class;
  protected $startBoundaryDataType = '';
  protected $userInputType = GoogleCloudContactcenterinsightsV1RuntimeAnnotationUserInput::class;
  protected $userInputDataType = '';

  
  public function setAnnotationId($annotationId)
  {
    $this->annotationId = $annotationId;
  }
  
  public function getAnnotationId()
  {
    return $this->annotationId;
  }
  
  public function setAnswerFeedback(GoogleCloudContactcenterinsightsV1AnswerFeedback $answerFeedback)
  {
    $this->answerFeedback = $answerFeedback;
  }
  
  public function getAnswerFeedback()
  {
    return $this->answerFeedback;
  }
  
  public function setArticleSuggestion(GoogleCloudContactcenterinsightsV1ArticleSuggestionData $articleSuggestion)
  {
    $this->articleSuggestion = $articleSuggestion;
  }
  
  public function getArticleSuggestion()
  {
    return $this->articleSuggestion;
  }
  
  public function setConversationSummarizationSuggestion(GoogleCloudContactcenterinsightsV1ConversationSummarizationSuggestionData $conversationSummarizationSuggestion)
  {
    $this->conversationSummarizationSuggestion = $conversationSummarizationSuggestion;
  }
  
  public function getConversationSummarizationSuggestion()
  {
    return $this->conversationSummarizationSuggestion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDialogflowInteraction(GoogleCloudContactcenterinsightsV1DialogflowInteractionData $dialogflowInteraction)
  {
    $this->dialogflowInteraction = $dialogflowInteraction;
  }
  
  public function getDialogflowInteraction()
  {
    return $this->dialogflowInteraction;
  }
  
  public function setEndBoundary(GoogleCloudContactcenterinsightsV1AnnotationBoundary $endBoundary)
  {
    $this->endBoundary = $endBoundary;
  }
  
  public function getEndBoundary()
  {
    return $this->endBoundary;
  }
  
  public function setFaqAnswer(GoogleCloudContactcenterinsightsV1FaqAnswerData $faqAnswer)
  {
    $this->faqAnswer = $faqAnswer;
  }
  
  public function getFaqAnswer()
  {
    return $this->faqAnswer;
  }
  
  public function setSmartComposeSuggestion(GoogleCloudContactcenterinsightsV1SmartComposeSuggestionData $smartComposeSuggestion)
  {
    $this->smartComposeSuggestion = $smartComposeSuggestion;
  }
  
  public function getSmartComposeSuggestion()
  {
    return $this->smartComposeSuggestion;
  }
  
  public function setSmartReply(GoogleCloudContactcenterinsightsV1SmartReplyData $smartReply)
  {
    $this->smartReply = $smartReply;
  }
  
  public function getSmartReply()
  {
    return $this->smartReply;
  }
  
  public function setStartBoundary(GoogleCloudContactcenterinsightsV1AnnotationBoundary $startBoundary)
  {
    $this->startBoundary = $startBoundary;
  }
  
  public function getStartBoundary()
  {
    return $this->startBoundary;
  }
  
  public function setUserInput(GoogleCloudContactcenterinsightsV1RuntimeAnnotationUserInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1RuntimeAnnotation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1RuntimeAnnotation');
