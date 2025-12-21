<?php


namespace Google\Service\Forms;

class TextAnswers extends \Google\Collection
{
  protected $collection_key = 'answers';
  protected $answersType = TextAnswer::class;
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


class_alias(TextAnswers::class, 'Google_Service_Forms_TextAnswers');
