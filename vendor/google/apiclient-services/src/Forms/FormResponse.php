<?php


namespace Google\Service\Forms;

class FormResponse extends \Google\Model
{
  protected $answersType = Answer::class;
  protected $answersDataType = 'map';
  
  public $createTime;
  
  public $formId;
  
  public $lastSubmittedTime;
  
  public $respondentEmail;
  
  public $responseId;
  
  public $totalScore;

  
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  
  public function getAnswers()
  {
    return $this->answers;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFormId($formId)
  {
    $this->formId = $formId;
  }
  
  public function getFormId()
  {
    return $this->formId;
  }
  
  public function setLastSubmittedTime($lastSubmittedTime)
  {
    $this->lastSubmittedTime = $lastSubmittedTime;
  }
  
  public function getLastSubmittedTime()
  {
    return $this->lastSubmittedTime;
  }
  
  public function setRespondentEmail($respondentEmail)
  {
    $this->respondentEmail = $respondentEmail;
  }
  
  public function getRespondentEmail()
  {
    return $this->respondentEmail;
  }
  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
  public function setTotalScore($totalScore)
  {
    $this->totalScore = $totalScore;
  }
  public function getTotalScore()
  {
    return $this->totalScore;
  }
}


class_alias(FormResponse::class, 'Google_Service_Forms_FormResponse');
