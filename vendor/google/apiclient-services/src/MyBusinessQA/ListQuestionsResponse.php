<?php


namespace Google\Service\MyBusinessQA;

class ListQuestionsResponse extends \Google\Collection
{
  protected $collection_key = 'questions';
  
  public $nextPageToken;
  protected $questionsType = Question::class;
  protected $questionsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQuestions($questions)
  {
    $this->questions = $questions;
  }
  
  public function getQuestions()
  {
    return $this->questions;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListQuestionsResponse::class, 'Google_Service_MyBusinessQA_ListQuestionsResponse');
