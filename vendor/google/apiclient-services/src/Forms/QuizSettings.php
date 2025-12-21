<?php


namespace Google\Service\Forms;

class QuizSettings extends \Google\Model
{
  
  public $isQuiz;

  
  public function setIsQuiz($isQuiz)
  {
    $this->isQuiz = $isQuiz;
  }
  
  public function getIsQuiz()
  {
    return $this->isQuiz;
  }
}


class_alias(QuizSettings::class, 'Google_Service_Forms_QuizSettings');
