<?php


namespace Google\Service\HangoutsChat;

class Inputs extends \Google\Model
{
  protected $dateInputType = DateInput::class;
  protected $dateInputDataType = '';
  protected $dateTimeInputType = DateTimeInput::class;
  protected $dateTimeInputDataType = '';
  protected $stringInputsType = StringInputs::class;
  protected $stringInputsDataType = '';
  protected $timeInputType = TimeInput::class;
  protected $timeInputDataType = '';

  
  public function setDateInput(DateInput $dateInput)
  {
    $this->dateInput = $dateInput;
  }
  
  public function getDateInput()
  {
    return $this->dateInput;
  }
  
  public function setDateTimeInput(DateTimeInput $dateTimeInput)
  {
    $this->dateTimeInput = $dateTimeInput;
  }
  
  public function getDateTimeInput()
  {
    return $this->dateTimeInput;
  }
  
  public function setStringInputs(StringInputs $stringInputs)
  {
    $this->stringInputs = $stringInputs;
  }
  
  public function getStringInputs()
  {
    return $this->stringInputs;
  }
  
  public function setTimeInput(TimeInput $timeInput)
  {
    $this->timeInput = $timeInput;
  }
  
  public function getTimeInput()
  {
    return $this->timeInput;
  }
}


class_alias(Inputs::class, 'Google_Service_HangoutsChat_Inputs');
