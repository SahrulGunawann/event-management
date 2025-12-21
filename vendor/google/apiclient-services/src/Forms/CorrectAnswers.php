<?php


namespace Google\Service\Forms;

class CorrectAnswers extends \Google\Collection
{
  protected $collection_key = 'answers';
  protected $answersType = CorrectAnswer::class;
  protected $answersDataType = 'array';

  
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  
  public function getAnswers()
  {
    return $this->answers;
  }
}


class_alias(CorrectAnswers::class, 'Google_Service_Forms_CorrectAnswers');
