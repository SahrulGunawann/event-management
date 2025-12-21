<?php


namespace Google\Service\Iam;

class LintResult extends \Google\Model
{
  
  public $debugMessage;
  
  public $fieldName;
  
  public $level;
  
  public $locationOffset;
  
  public $severity;
  
  public $validationUnitName;

  
  public function setDebugMessage($debugMessage)
  {
    $this->debugMessage = $debugMessage;
  }
  
  public function getDebugMessage()
  {
    return $this->debugMessage;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setLocationOffset($locationOffset)
  {
    $this->locationOffset = $locationOffset;
  }
  
  public function getLocationOffset()
  {
    return $this->locationOffset;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setValidationUnitName($validationUnitName)
  {
    $this->validationUnitName = $validationUnitName;
  }
  
  public function getValidationUnitName()
  {
    return $this->validationUnitName;
  }
}


class_alias(LintResult::class, 'Google_Service_Iam_LintResult');
