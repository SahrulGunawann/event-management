<?php


namespace Google\Service\Merchant;

class IssueSeverityPerReportingContext extends \Google\Collection
{
  protected $collection_key = 'disapprovedCountries';
  
  public $demotedCountries;
  
  public $disapprovedCountries;
  
  public $reportingContext;

  
  public function setDemotedCountries($demotedCountries)
  {
    $this->demotedCountries = $demotedCountries;
  }
  
  public function getDemotedCountries()
  {
    return $this->demotedCountries;
  }
  
  public function setDisapprovedCountries($disapprovedCountries)
  {
    $this->disapprovedCountries = $disapprovedCountries;
  }
  
  public function getDisapprovedCountries()
  {
    return $this->disapprovedCountries;
  }
  
  public function setReportingContext($reportingContext)
  {
    $this->reportingContext = $reportingContext;
  }
  
  public function getReportingContext()
  {
    return $this->reportingContext;
  }
}


class_alias(IssueSeverityPerReportingContext::class, 'Google_Service_Merchant_IssueSeverityPerReportingContext');
