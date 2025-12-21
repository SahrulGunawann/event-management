<?php


namespace Google\Service\CloudTalentSolution;

class CompensationFilter extends \Google\Collection
{
  
  public const TYPE_FILTER_TYPE_UNSPECIFIED = 'FILTER_TYPE_UNSPECIFIED';
  
  public const TYPE_UNIT_ONLY = 'UNIT_ONLY';
  
  public const TYPE_UNIT_AND_AMOUNT = 'UNIT_AND_AMOUNT';
  
  public const TYPE_ANNUALIZED_BASE_AMOUNT = 'ANNUALIZED_BASE_AMOUNT';
  
  public const TYPE_ANNUALIZED_TOTAL_AMOUNT = 'ANNUALIZED_TOTAL_AMOUNT';
  protected $collection_key = 'units';
  
  public $includeJobsWithUnspecifiedCompensationRange;
  protected $rangeType = CompensationRange::class;
  protected $rangeDataType = '';
  
  public $type;
  
  public $units;

  
  public function setIncludeJobsWithUnspecifiedCompensationRange($includeJobsWithUnspecifiedCompensationRange)
  {
    $this->includeJobsWithUnspecifiedCompensationRange = $includeJobsWithUnspecifiedCompensationRange;
  }
  
  public function getIncludeJobsWithUnspecifiedCompensationRange()
  {
    return $this->includeJobsWithUnspecifiedCompensationRange;
  }
  
  public function setRange(CompensationRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnits($units)
  {
    $this->units = $units;
  }
  
  public function getUnits()
  {
    return $this->units;
  }
}


class_alias(CompensationFilter::class, 'Google_Service_CloudTalentSolution_CompensationFilter');
