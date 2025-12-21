<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentRequestInputContent extends \Google\Model
{
  protected $textInputType = GoogleChecksAisafetyV1alphaTextInput::class;
  protected $textInputDataType = '';

  
  public function setTextInput(GoogleChecksAisafetyV1alphaTextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentRequestInputContent::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentRequestInputContent');
