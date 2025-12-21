<?php


namespace Google\Service\CloudBillingBudget;

class GoogleCloudBillingBudgetsV1Filter extends \Google\Collection
{
  
  public const CALENDAR_PERIOD_CALENDAR_PERIOD_UNSPECIFIED = 'CALENDAR_PERIOD_UNSPECIFIED';
  
  public const CALENDAR_PERIOD_MONTH = 'MONTH';
  
  public const CALENDAR_PERIOD_QUARTER = 'QUARTER';
  
  public const CALENDAR_PERIOD_YEAR = 'YEAR';
  public const CREDIT_TYPES_TREATMENT_CREDIT_TYPES_TREATMENT_UNSPECIFIED = 'CREDIT_TYPES_TREATMENT_UNSPECIFIED';
  
  public const CREDIT_TYPES_TREATMENT_INCLUDE_ALL_CREDITS = 'INCLUDE_ALL_CREDITS';
  
  public const CREDIT_TYPES_TREATMENT_EXCLUDE_ALL_CREDITS = 'EXCLUDE_ALL_CREDITS';
  
  public const CREDIT_TYPES_TREATMENT_INCLUDE_SPECIFIED_CREDITS = 'INCLUDE_SPECIFIED_CREDITS';
  protected $collection_key = 'subaccounts';
  
  public $calendarPeriod;
  
  public $creditTypes;
  
  public $creditTypesTreatment;
  protected $customPeriodType = GoogleCloudBillingBudgetsV1CustomPeriod::class;
  protected $customPeriodDataType = '';
  
  public $labels;
  
  public $projects;
  
  public $resourceAncestors;
  
  public $services;
  
  public $subaccounts;

  
  public function setCalendarPeriod($calendarPeriod)
  {
    $this->calendarPeriod = $calendarPeriod;
  }
  
  public function getCalendarPeriod()
  {
    return $this->calendarPeriod;
  }
  
  public function setCreditTypes($creditTypes)
  {
    $this->creditTypes = $creditTypes;
  }
  
  public function getCreditTypes()
  {
    return $this->creditTypes;
  }
  
  public function setCreditTypesTreatment($creditTypesTreatment)
  {
    $this->creditTypesTreatment = $creditTypesTreatment;
  }
  
  public function getCreditTypesTreatment()
  {
    return $this->creditTypesTreatment;
  }
  
  public function setCustomPeriod(GoogleCloudBillingBudgetsV1CustomPeriod $customPeriod)
  {
    $this->customPeriod = $customPeriod;
  }
  
  public function getCustomPeriod()
  {
    return $this->customPeriod;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setProjects($projects)
  {
    $this->projects = $projects;
  }
  
  public function getProjects()
  {
    return $this->projects;
  }
  
  public function setResourceAncestors($resourceAncestors)
  {
    $this->resourceAncestors = $resourceAncestors;
  }
  
  public function getResourceAncestors()
  {
    return $this->resourceAncestors;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setSubaccounts($subaccounts)
  {
    $this->subaccounts = $subaccounts;
  }
  
  public function getSubaccounts()
  {
    return $this->subaccounts;
  }
}


class_alias(GoogleCloudBillingBudgetsV1Filter::class, 'Google_Service_CloudBillingBudget_GoogleCloudBillingBudgetsV1Filter');
