<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue extends \Google\Model
{
  
  public $boolValue;
  
  public $key;
  
  public $naValue;
  
  public $normalizedScore;
  
  public $numValue;
  
  public $potentialScore;
  
  public $score;
  
  public $skipValue;
  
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
  public function setNormalizedScore($normalizedScore)
  {
    $this->normalizedScore = $normalizedScore;
  }
  public function getNormalizedScore()
  {
    return $this->normalizedScore;
  }
  public function setNumValue($numValue)
  {
    $this->numValue = $numValue;
  }
  public function getNumValue()
  {
    return $this->numValue;
  }
  public function setPotentialScore($potentialScore)
  {
    $this->potentialScore = $potentialScore;
  }
  public function getPotentialScore()
  {
    return $this->potentialScore;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSkipValue($skipValue)
  {
    $this->skipValue = $skipValue;
  }
  
  public function getSkipValue()
  {
    return $this->skipValue;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue');
