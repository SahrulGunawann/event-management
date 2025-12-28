<?php


namespace Google\Service\Classroom;

class MultipleChoiceSubmission extends \Google\Model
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


class_alias(MultipleChoiceSubmission::class, 'Google_Service_Classroom_MultipleChoiceSubmission');
