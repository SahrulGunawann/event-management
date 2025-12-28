<?php


namespace Google\Service\Networkconnectivity;

class BillingView extends \Google\Collection
{
  protected $collection_key = 'reportRequests';
  protected $reportRequestsType = ReportRequest::class;
  protected $reportRequestsDataType = 'array';

  
  public function setReportRequests($reportRequests)
  {
    $this->reportRequests = $reportRequests;
  }
  
  public function getReportRequests()
  {
    return $this->reportRequests;
  }
}


class_alias(BillingView::class, 'Google_Service_Networkconnectivity_BillingView');
