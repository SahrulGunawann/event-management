<?php


namespace Google\Service\AnalyticsReporting;

class ReportData extends \Google\Collection
{
  protected $collection_key = 'totals';
  
  public $dataLastRefreshed;
  
  public $emptyReason;
  
  public $isDataGolden;
  protected $maximumsType = DateRangeValues::class;
  protected $maximumsDataType = 'array';
  protected $minimumsType = DateRangeValues::class;
  protected $minimumsDataType = 'array';
  
  public $rowCount;
  protected $rowsType = ReportRow::class;
  protected $rowsDataType = 'array';
  
  public $samplesReadCounts;
  
  public $samplingSpaceSizes;
  protected $totalsType = DateRangeValues::class;
  protected $totalsDataType = 'array';

  
  public function setDataLastRefreshed($dataLastRefreshed)
  {
    $this->dataLastRefreshed = $dataLastRefreshed;
  }
  
  public function getDataLastRefreshed()
  {
    return $this->dataLastRefreshed;
  }
  
  public function setEmptyReason($emptyReason)
  {
    $this->emptyReason = $emptyReason;
  }
  
  public function getEmptyReason()
  {
    return $this->emptyReason;
  }
  
  public function setIsDataGolden($isDataGolden)
  {
    $this->isDataGolden = $isDataGolden;
  }
  
  public function getIsDataGolden()
  {
    return $this->isDataGolden;
  }
  
  public function setMaximums($maximums)
  {
    $this->maximums = $maximums;
  }
  
  public function getMaximums()
  {
    return $this->maximums;
  }
  
  public function setMinimums($minimums)
  {
    $this->minimums = $minimums;
  }
  
  public function getMinimums()
  {
    return $this->minimums;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSamplesReadCounts($samplesReadCounts)
  {
    $this->samplesReadCounts = $samplesReadCounts;
  }
  
  public function getSamplesReadCounts()
  {
    return $this->samplesReadCounts;
  }
  
  public function setSamplingSpaceSizes($samplingSpaceSizes)
  {
    $this->samplingSpaceSizes = $samplingSpaceSizes;
  }
  
  public function getSamplingSpaceSizes()
  {
    return $this->samplingSpaceSizes;
  }
  
  public function setTotals($totals)
  {
    $this->totals = $totals;
  }
  
  public function getTotals()
  {
    return $this->totals;
  }
}


class_alias(ReportData::class, 'Google_Service_AnalyticsReporting_ReportData');
