<?php


namespace Google\Service\Container;

class AutopilotCompatibilityIssue extends \Google\Collection
{
  
  public const INCOMPATIBILITY_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const INCOMPATIBILITY_TYPE_INCOMPATIBILITY = 'INCOMPATIBILITY';
  
  public const INCOMPATIBILITY_TYPE_ADDITIONAL_CONFIG_REQUIRED = 'ADDITIONAL_CONFIG_REQUIRED';
  
  public const INCOMPATIBILITY_TYPE_PASSED_WITH_OPTIONAL_CONFIG = 'PASSED_WITH_OPTIONAL_CONFIG';
  protected $collection_key = 'subjects';
  
  public $constraintType;
  
  public $description;
  
  public $documentationUrl;
  
  public $incompatibilityType;
  
  public $lastObservation;
  
  public $subjects;

  
  public function setConstraintType($constraintType)
  {
    $this->constraintType = $constraintType;
  }
  
  public function getConstraintType()
  {
    return $this->constraintType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDocumentationUrl($documentationUrl)
  {
    $this->documentationUrl = $documentationUrl;
  }
  
  public function getDocumentationUrl()
  {
    return $this->documentationUrl;
  }
  
  public function setIncompatibilityType($incompatibilityType)
  {
    $this->incompatibilityType = $incompatibilityType;
  }
  
  public function getIncompatibilityType()
  {
    return $this->incompatibilityType;
  }
  
  public function setLastObservation($lastObservation)
  {
    $this->lastObservation = $lastObservation;
  }
  
  public function getLastObservation()
  {
    return $this->lastObservation;
  }
  
  public function setSubjects($subjects)
  {
    $this->subjects = $subjects;
  }
  
  public function getSubjects()
  {
    return $this->subjects;
  }
}


class_alias(AutopilotCompatibilityIssue::class, 'Google_Service_Container_AutopilotCompatibilityIssue');
