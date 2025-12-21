<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaQuestionAnswerChoice extends \Google\Model
{
  
  public $boolValue;
  
  public $key;
  
  public $naValue;
  
  public $numValue;
  
  public $score;
  
  public $strValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setNaValue($naValue)
  {
    $this->naValue = $naValue;
  }
  
  public function getNaValue()
  {
    return $this->naValue;
  }
  public function setNumValue($numValue)
  {
    $this->numValue = $numValue;
  }
  public function getNumValue()
  {
    return $this->numValue;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setStrValue($strValue)
  {
    $this->strValue = $strValue;
  }
  
  public function getStrValue()
  {
    return $this->strValue;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QaQuestionAnswerChoice::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaQuestionAnswerChoice');
