<?php


namespace Google\Service\CloudTalentSolution;

class CompensationInfo extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $annualizedBaseCompensationRangeType = CompensationRange::class;
  protected $annualizedBaseCompensationRangeDataType = '';
  protected $annualizedTotalCompensationRangeType = CompensationRange::class;
  protected $annualizedTotalCompensationRangeDataType = '';
  protected $entriesType = CompensationEntry::class;
  protected $entriesDataType = 'array';

  
  public function setAnnualizedBaseCompensationRange(CompensationRange $annualizedBaseCompensationRange)
  {
    $this->annualizedBaseCompensationRange = $annualizedBaseCompensationRange;
  }
  
  public function getAnnualizedBaseCompensationRange()
  {
    return $this->annualizedBaseCompensationRange;
  }
  
  public function setAnnualizedTotalCompensationRange(CompensationRange $annualizedTotalCompensationRange)
  {
    $this->annualizedTotalCompensationRange = $annualizedTotalCompensationRange;
  }
  
  public function getAnnualizedTotalCompensationRange()
  {
    return $this->annualizedTotalCompensationRange;
  }
  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(CompensationInfo::class, 'Google_Service_CloudTalentSolution_CompensationInfo');
