<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickGenericAnswerCard extends \Google\Model
{
  
  public $answer;
  
  public $title;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(EnterpriseTopazSidekickGenericAnswerCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickGenericAnswerCard');
