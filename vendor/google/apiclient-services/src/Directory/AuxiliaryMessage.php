<?php


namespace Google\Service\Directory;

class AuxiliaryMessage extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_SEVERITY_INFO = 'SEVERITY_INFO';
  
  public const SEVERITY_SEVERITY_WARNING = 'SEVERITY_WARNING';
  
  public const SEVERITY_SEVERITY_ERROR = 'SEVERITY_ERROR';
  
  public $auxiliaryMessage;
  
  public $fieldMask;
  
  public $severity;

  
  public function setAuxiliaryMessage($auxiliaryMessage)
  {
    $this->auxiliaryMessage = $auxiliaryMessage;
  }
  
  public function getAuxiliaryMessage()
  {
    return $this->auxiliaryMessage;
  }
  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(AuxiliaryMessage::class, 'Google_Service_Directory_AuxiliaryMessage');
