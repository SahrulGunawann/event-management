<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DtmfInput extends \Google\Model
{
  
  public $digits;
  
  public $finishDigit;

  
  public function setDigits($digits)
  {
    $this->digits = $digits;
  }
  
  public function getDigits()
  {
    return $this->digits;
  }
  
  public function setFinishDigit($finishDigit)
  {
    $this->finishDigit = $finishDigit;
  }
  
  public function getFinishDigit()
  {
    return $this->finishDigit;
  }
}


class_alias(GoogleCloudDialogflowCxV3DtmfInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DtmfInput');
