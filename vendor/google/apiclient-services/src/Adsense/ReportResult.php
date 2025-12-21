<?php


namespace Google\Service\Adsense;

class ReportResult extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $averagesType = Row::class;
  protected $averagesDataType = '';
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  protected $headersType = Header::class;
  protected $headersDataType = 'array';
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  
  public $totalMatchedRows;
  protected $totalsType = Row::class;
  protected $totalsDataType = '';
  
  public $warnings;

  
  public function setAverages(Row $averages)
  {
    $this->averages = $averages;
  }
  
  public function getAverages()
  {
    return $this->averages;
  }
  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTotalMatchedRows($totalMatchedRows)
  {
    $this->totalMatchedRows = $totalMatchedRows;
  }
  
  public function getTotalMatchedRows()
  {
    return $this->totalMatchedRows;
  }
  
  public function setTotals(Row $totals)
  {
    $this->totals = $totals;
  }
  
  public function getTotals()
  {
    return $this->totals;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(ReportResult::class, 'Google_Service_Adsense_ReportResult');
