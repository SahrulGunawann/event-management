<?php


namespace Google\Service\ManufacturerCenter;

class Issue extends \Google\Collection
{
  
  public const RESOLUTION_RESOLUTION_UNSPECIFIED = 'RESOLUTION_UNSPECIFIED';
  
  public const RESOLUTION_USER_ACTION = 'USER_ACTION';
  
  public const RESOLUTION_PENDING_PROCESSING = 'PENDING_PROCESSING';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_INFO = 'INFO';
  protected $collection_key = 'applicableCountries';
  
  public $applicableCountries;
  
  public $attribute;
  
  public $description;
  
  public $destination;
  
  public $resolution;
  
  public $severity;
  
  public $timestamp;
  
  public $title;
  
  public $type;

  
  public function setApplicableCountries($applicableCountries)
  {
    $this->applicableCountries = $applicableCountries;
  }
  
  public function getApplicableCountries()
  {
    return $this->applicableCountries;
  }
  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(Issue::class, 'Google_Service_ManufacturerCenter_Issue');
