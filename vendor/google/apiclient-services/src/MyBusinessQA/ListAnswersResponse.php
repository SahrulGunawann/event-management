<?php


namespace Google\Service\MyBusinessQA;

class ListAnswersResponse extends \Google\Collection
{
  protected $collection_key = 'answers';
  protected $answersType = Answer::class;
  protected $answersDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  
  public function getAnswers()
  {
    return $this->answers;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListAnswersResponse::class, 'Google_Service_MyBusinessQA_ListAnswersResponse');
