<?php


namespace Google\Service\PeopleService;

class Organization extends \Google\Model
{
  
  public $costCenter;
  
  public $current;
  
  public $department;
  
  public $domain;
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  
  public $formattedType;
  
  public $fullTimeEquivalentMillipercent;
  
  public $jobDescription;
  
  public $location;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $name;
  
  public $phoneticName;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  
  public $symbol;
  
  public $title;
  
  public $type;

  
  public function setCostCenter($costCenter)
  {
    $this->costCenter = $costCenter;
  }
  
  public function getCostCenter()
  {
    return $this->costCenter;
  }
  
  public function setCurrent($current)
  {
    $this->current = $current;
  }
  
  public function getCurrent()
  {
    return $this->current;
  }
  
  public function setDepartment($department)
  {
    $this->department = $department;
  }
  
  public function getDepartment()
  {
    return $this->department;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setFormattedType($formattedType)
  {
    $this->formattedType = $formattedType;
  }
  
  public function getFormattedType()
  {
    return $this->formattedType;
  }
  
  public function setFullTimeEquivalentMillipercent($fullTimeEquivalentMillipercent)
  {
    $this->fullTimeEquivalentMillipercent = $fullTimeEquivalentMillipercent;
  }
  
  public function getFullTimeEquivalentMillipercent()
  {
    return $this->fullTimeEquivalentMillipercent;
  }
  
  public function setJobDescription($jobDescription)
  {
    $this->jobDescription = $jobDescription;
  }
  
  public function getJobDescription()
  {
    return $this->jobDescription;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhoneticName($phoneticName)
  {
    $this->phoneticName = $phoneticName;
  }
  
  public function getPhoneticName()
  {
    return $this->phoneticName;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setSymbol($symbol)
  {
    $this->symbol = $symbol;
  }
  
  public function getSymbol()
  {
    return $this->symbol;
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


class_alias(Organization::class, 'Google_Service_PeopleService_Organization');
