<?php


namespace Google\Service\AdExchangeBuyer;

class PerformanceReportList extends \Google\Collection
{
  protected $collection_key = 'performanceReport';
  public $kind;
  protected $performanceReportType = PerformanceReport::class;
  protected $performanceReportDataType = 'array';

  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPerformanceReport($performanceReport)
  {
    $this->performanceReport = $performanceReport;
  }
  
  public function getPerformanceReport()
  {
    return $this->performanceReport;
  }
}


class_alias(PerformanceReportList::class, 'Google_Service_AdExchangeBuyer_PerformanceReportList');
