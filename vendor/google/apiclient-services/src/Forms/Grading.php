<?php


namespace Google\Service\Forms;

class Grading extends \Google\Model
{
  protected $correctAnswersType = CorrectAnswers::class;
  protected $correctAnswersDataType = '';
  protected $generalFeedbackType = Feedback::class;
  protected $generalFeedbackDataType = '';
  
  public $pointValue;
  protected $whenRightType = Feedback::class;
  protected $whenRightDataType = '';
  protected $whenWrongType = Feedback::class;
  protected $whenWrongDataType = '';

  
  public function setCorrectAnswers(CorrectAnswers $correctAnswers)
  {
    $this->correctAnswers = $correctAnswers;
  }
  
  public function getCorrectAnswers()
  {
    return $this->correctAnswers;
  }
  
  public function setGeneralFeedback(Feedback $generalFeedback)
  {
    $this->generalFeedback = $generalFeedback;
  }
  
  public function getGeneralFeedback()
  {
    return $this->generalFeedback;
  }
  
  public function setPointValue($pointValue)
  {
    $this->pointValue = $pointValue;
  }
  
  public function getPointValue()
  {
    return $this->pointValue;
  }
  
  public function setWhenRight(Feedback $whenRight)
  {
    $this->whenRight = $whenRight;
  }
  
  public function getWhenRight()
  {
    return $this->whenRight;
  }
  
  public function setWhenWrong(Feedback $whenWrong)
  {
    $this->whenWrong = $whenWrong;
  }
  
  public function getWhenWrong()
  {
    return $this->whenWrong;
  }
}


class_alias(Grading::class, 'Google_Service_Forms_Grading');
