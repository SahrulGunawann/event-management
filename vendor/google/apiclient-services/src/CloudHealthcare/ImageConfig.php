<?php


namespace Google\Service\CloudHealthcare;

class ImageConfig extends \Google\Model
{
  
  public const TEXT_REDACTION_MODE_TEXT_REDACTION_MODE_UNSPECIFIED = 'TEXT_REDACTION_MODE_UNSPECIFIED';
  
  public const TEXT_REDACTION_MODE_REDACT_ALL_TEXT = 'REDACT_ALL_TEXT';
  
  public const TEXT_REDACTION_MODE_REDACT_SENSITIVE_TEXT = 'REDACT_SENSITIVE_TEXT';
  
  public const TEXT_REDACTION_MODE_REDACT_NO_TEXT = 'REDACT_NO_TEXT';
  
  public $textRedactionMode;

  
  public function setTextRedactionMode($textRedactionMode)
  {
    $this->textRedactionMode = $textRedactionMode;
  }
  
  public function getTextRedactionMode()
  {
    return $this->textRedactionMode;
  }
}


class_alias(ImageConfig::class, 'Google_Service_CloudHealthcare_ImageConfig');
