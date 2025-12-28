<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SuggestArticlesResponse extends \Google\Collection
{
  protected $collection_key = 'articleAnswers';
  protected $articleAnswersType = GoogleCloudDialogflowV2beta1ArticleAnswer::class;
  protected $articleAnswersDataType = 'array';
  
  public $contextSize;
  
  public $latestMessage;

  
  public function setArticleAnswers($articleAnswers)
  {
    $this->articleAnswers = $articleAnswers;
  }
  
  public function getArticleAnswers()
  {
    return $this->articleAnswers;
  }
  
  public function setContextSize($contextSize)
  {
    $this->contextSize = $contextSize;
  }
  
  public function getContextSize()
  {
    return $this->contextSize;
  }
  
  public function setLatestMessage($latestMessage)
  {
    $this->latestMessage = $latestMessage;
  }
  
  public function getLatestMessage()
  {
    return $this->latestMessage;
  }
}


class_alias(GoogleCloudDialogflowV2beta1SuggestArticlesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SuggestArticlesResponse');
