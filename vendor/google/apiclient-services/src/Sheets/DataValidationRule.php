<?php


namespace Google\Service\Sheets;

class DataValidationRule extends \Google\Model
{
  protected $conditionType = BooleanCondition::class;
  protected $conditionDataType = '';
  
  public $inputMessage;
  
  public $showCustomUi;
  
  public $strict;

  
  public function setCondition(BooleanCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setInputMessage($inputMessage)
  {
    $this->inputMessage = $inputMessage;
  }
  
  public function getInputMessage()
  {
    return $this->inputMessage;
  }
  
  public function setShowCustomUi($showCustomUi)
  {
    $this->showCustomUi = $showCustomUi;
  }
  
  public function getShowCustomUi()
  {
    return $this->showCustomUi;
  }
  
  public function setStrict($strict)
  {
    $this->strict = $strict;
  }
  
  public function getStrict()
  {
    return $this->strict;
  }
}


class_alias(DataValidationRule::class, 'Google_Service_Sheets_DataValidationRule');
