<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAnswerAnswerListLabeledAnswer extends \Google\Model
{
  
  public $answer;
  
  public $label;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(EnterpriseTopazSidekickAnswerAnswerListLabeledAnswer::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAnswerAnswerListLabeledAnswer');
