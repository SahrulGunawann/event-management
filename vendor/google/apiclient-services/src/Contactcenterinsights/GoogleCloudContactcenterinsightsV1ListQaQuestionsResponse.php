<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListQaQuestionsResponse extends \Google\Collection
{
  protected $collection_key = 'qaQuestions';
  
  public $nextPageToken;
  protected $qaQuestionsType = GoogleCloudContactcenterinsightsV1QaQuestion::class;
  protected $qaQuestionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQaQuestions($qaQuestions)
  {
    $this->qaQuestions = $qaQuestions;
  }
  
  public function getQaQuestions()
  {
    return $this->qaQuestions;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListQaQuestionsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListQaQuestionsResponse');
