<?php


namespace Google\Service\AnalyticsReporting;

class GetReportsRequest extends \Google\Collection
{
  protected $collection_key = 'reportRequests';
  protected $reportRequestsType = ReportRequest::class;
  protected $reportRequestsDataType = 'array';
  
  public $useResourceQuotas;

  
  public function setReportRequests($reportRequests)
  {
    $this->reportRequests = $reportRequests;
  }
  
  public function getReportRequests()
  {
    return $this->reportRequests;
  }
  
  public function setUseResourceQuotas($useResourceQuotas)
  {
    $this->useResourceQuotas = $useResourceQuotas;
  }
  
  public function getUseResourceQuotas()
  {
    return $this->useResourceQuotas;
  }
}


class_alias(GetReportsRequest::class, 'Google_Service_AnalyticsReporting_GetReportsRequest');
