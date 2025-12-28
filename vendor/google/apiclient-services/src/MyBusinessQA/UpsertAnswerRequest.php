<?php


namespace Google\Service\MyBusinessQA;

class UpsertAnswerRequest extends \Google\Model
{
  protected $answerType = Answer::class;
  protected $answerDataType = '';

  
  public function setAnswer(Answer $answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
}


class_alias(UpsertAnswerRequest::class, 'Google_Service_MyBusinessQA_UpsertAnswerRequest');
