<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainRuntimeAnnotation extends \Google\Model
{
  
  public $annotationId;
  protected $answerFeedbackType = GoogleCloudContactcenterinsightsV1mainAnswerFeedback::class;
  protected $answerFeedbackDataType = '';
  protected $articleSuggestionType = GoogleCloudContactcenterinsightsV1mainArticleSuggestionData::class;
  protected $articleSuggestionDataType = '';
  protected $conversationSummarizationSuggestionType = GoogleCloudContactcenterinsightsV1mainConversationSummarizationSuggestionData::class;
  protected $conversationSummarizationSuggestionDataType = '';
  
  public $createTime;
  protected $dialogflowInteractionType = GoogleCloudContactcenterinsightsV1mainDialogflowInteractionData::class;
  protected $dialogflowInteractionDataType = '';
  protected $endBoundaryType = GoogleCloudContactcenterinsightsV1mainAnnotationBoundary::class;
  protected $endBoundaryDataType = '';
  protected $faqAnswerType = GoogleCloudContactcenterinsightsV1mainFaqAnswerData::class;
  protected $faqAnswerDataType = '';
  protected $smartComposeSuggestionType = GoogleCloudContactcenterinsightsV1mainSmartComposeSuggestionData::class;
  protected $smartComposeSuggestionDataType = '';
  protected $smartReplyType = GoogleCloudContactcenterinsightsV1mainSmartReplyData::class;
  protected $smartReplyDataType = '';
  protected $startBoundaryType = GoogleCloudContactcenterinsightsV1mainAnnotationBoundary::class;
  protected $startBoundaryDataType = '';
  protected $userInputType = GoogleCloudContactcenterinsightsV1mainRuntimeAnnotationUserInput::class;
  protected $userInputDataType = '';

  
  public function setAnnotationId($annotationId)
  {
    $this->annotationId = $annotationId;
  }
  
  public function getAnnotationId()
  {
    return $this->annotationId;
  }
  
  public function setAnswerFeedback(GoogleCloudContactcenterinsightsV1mainAnswerFeedback $answerFeedback)
  {
    $this->answerFeedback = $answerFeedback;
  }
  
  public function getAnswerFeedback()
  {
    return $this->answerFeedback;
  }
  
  public function setArticleSuggestion(GoogleCloudContactcenterinsightsV1mainArticleSuggestionData $articleSuggestion)
  {
    $this->articleSuggestion = $articleSuggestion;
  }
  
  public function getArticleSuggestion()
  {
    return $this->articleSuggestion;
  }
  
  public function setConversationSummarizationSuggestion(GoogleCloudContactcenterinsightsV1mainConversationSummarizationSuggestionData $conversationSummarizationSuggestion)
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
  
  public function setDialogflowInteraction(GoogleCloudContactcenterinsightsV1mainDialogflowInteractionData $dialogflowInteraction)
  {
    $this->dialogflowInteraction = $dialogflowInteraction;
  }
  
  public function getDialogflowInteraction()
  {
    return $this->dialogflowInteraction;
  }
  
  public function setEndBoundary(GoogleCloudContactcenterinsightsV1mainAnnotationBoundary $endBoundary)
  {
    $this->endBoundary = $endBoundary;
  }
  
  public function getEndBoundary()
  {
    return $this->endBoundary;
  }
  
  public function setFaqAnswer(GoogleCloudContactcenterinsightsV1mainFaqAnswerData $faqAnswer)
  {
    $this->faqAnswer = $faqAnswer;
  }
  
  public function getFaqAnswer()
  {
    return $this->faqAnswer;
  }
  
  public function setSmartComposeSuggestion(GoogleCloudContactcenterinsightsV1mainSmartComposeSuggestionData $smartComposeSuggestion)
  {
    $this->smartComposeSuggestion = $smartComposeSuggestion;
  }
  
  public function getSmartComposeSuggestion()
  {
    return $this->smartComposeSuggestion;
  }
  
  public function setSmartReply(GoogleCloudContactcenterinsightsV1mainSmartReplyData $smartReply)
  {
    $this->smartReply = $smartReply;
  }
  
  public function getSmartReply()
  {
    return $this->smartReply;
  }
  
  public function setStartBoundary(GoogleCloudContactcenterinsightsV1mainAnnotationBoundary $startBoundary)
  {
    $this->startBoundary = $startBoundary;
  }
  
  public function getStartBoundary()
  {
    return $this->startBoundary;
  }
  
  public function setUserInput(GoogleCloudContactcenterinsightsV1mainRuntimeAnnotationUserInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainRuntimeAnnotation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainRuntimeAnnotation');
