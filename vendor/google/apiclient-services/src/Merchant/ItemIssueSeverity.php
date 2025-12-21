<?php


namespace Google\Service\Merchant;

class ItemIssueSeverity extends \Google\Collection
{
  protected $collection_key = 'severityPerReportingContext';
  
  public $aggregatedSeverity;
  protected $severityPerReportingContextType = IssueSeverityPerReportingContext::class;
  protected $severityPerReportingContextDataType = 'array';

  
  public function setAggregatedSeverity($aggregatedSeverity)
  {
    $this->aggregatedSeverity = $aggregatedSeverity;
  }
  
  public function getAggregatedSeverity()
  {
    return $this->aggregatedSeverity;
  }
  
  public function setSeverityPerReportingContext($severityPerReportingContext)
  {
    $this->severityPerReportingContext = $severityPerReportingContext;
  }
  
  public function getSeverityPerReportingContext()
  {
    return $this->severityPerReportingContext;
  }
}


class_alias(ItemIssueSeverity::class, 'Google_Service_Merchant_ItemIssueSeverity');
