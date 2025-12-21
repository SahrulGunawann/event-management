<?php


namespace Google\Service\Classroom;

class ShortAnswerSubmission extends \Google\Model
{
  
  public $answer;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
}


class_alias(ShortAnswerSubmission::class, 'Google_Service_Classroom_ShortAnswerSubmission');
