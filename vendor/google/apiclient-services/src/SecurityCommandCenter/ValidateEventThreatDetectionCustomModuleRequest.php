<?php


namespace Google\Service\SecurityCommandCenter;

class ValidateEventThreatDetectionCustomModuleRequest extends \Google\Model
{
  
  public $rawText;
  
  public $type;

  
  public function setRawText($rawText)
  {
    $this->rawText = $rawText;
  }
  
  public function getRawText()
  {
    return $this->rawText;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ValidateEventThreatDetectionCustomModuleRequest::class, 'Google_Service_SecurityCommandCenter_ValidateEventThreatDetectionCustomModuleRequest');
