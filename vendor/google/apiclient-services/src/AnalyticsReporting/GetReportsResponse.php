<?php


namespace Google\Service\AnalyticsReporting;

class GetReportsResponse extends \Google\Collection
{
  protected $collection_key = 'reports';
  
  public $queryCost;
  protected $reportsType = Report::class;
  protected $reportsDataType = 'array';
  protected $resourceQuotasRemainingType = ResourceQuotasRemaining::class;
  protected $resourceQuotasRemainingDataType = '';

  
  public function setQueryCost($queryCost)
  {
    $this->queryCost = $queryCost;
  }
  
  public function getQueryCost()
  {
    return $this->queryCost;
  }
  
  public function setReports($reports)
  {
    $this->reports = $reports;
  }
  
  public function getReports()
  {
    return $this->reports;
  }
  
  public function setResourceQuotasRemaining(ResourceQuotasRemaining $resourceQuotasRemaining)
  {
    $this->resourceQuotasRemaining = $resourceQuotasRemaining;
  }
  
  public function getResourceQuotasRemaining()
  {
    return $this->resourceQuotasRemaining;
  }
}


class_alias(GetReportsResponse::class, 'Google_Service_AnalyticsReporting_GetReportsResponse');
