<?php


namespace Google\Service\FirebaseRules;

class Issue extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_DEPRECATION = 'DEPRECATION';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public $description;
  
  public $severity;
  protected $sourcePositionType = SourcePosition::class;
  protected $sourcePositionDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSourcePosition(SourcePosition $sourcePosition)
  {
    $this->sourcePosition = $sourcePosition;
  }
  
  public function getSourcePosition()
  {
    return $this->sourcePosition;
  }
}


class_alias(Issue::class, 'Google_Service_FirebaseRules_Issue');
