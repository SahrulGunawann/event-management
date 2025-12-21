<?php


namespace Google\Service\Forms;

class Grade extends \Google\Model
{
  
  public $correct;
  protected $feedbackType = Feedback::class;
  protected $feedbackDataType = '';
  
  public $score;

  
  public function setCorrect($correct)
  {
    $this->correct = $correct;
  }
  
  public function getCorrect()
  {
    return $this->correct;
  }
  
  public function setFeedback(Feedback $feedback)
  {
    $this->feedback = $feedback;
  }
  
  public function getFeedback()
  {
    return $this->feedback;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(Grade::class, 'Google_Service_Forms_Grade');
