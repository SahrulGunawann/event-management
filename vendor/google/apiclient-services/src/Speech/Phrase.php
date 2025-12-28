<?php


namespace Google\Service\Speech;

class Phrase extends \Google\Model
{
  
  public $boost;
  
  public $value;

  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Phrase::class, 'Google_Service_Speech_Phrase');
