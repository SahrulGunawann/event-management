<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanEventDataProfileAppliedConfigs extends \Google\Model
{
  
  public $columnFilterApplied;
  
  public $rowFilterApplied;
  
  public $samplingPercent;

  
  public function setColumnFilterApplied($columnFilterApplied)
  {
    $this->columnFilterApplied = $columnFilterApplied;
  }
  
  public function getColumnFilterApplied()
  {
    return $this->columnFilterApplied;
  }
  
  public function setRowFilterApplied($rowFilterApplied)
  {
    $this->rowFilterApplied = $rowFilterApplied;
  }
  
  public function getRowFilterApplied()
  {
    return $this->rowFilterApplied;
  }
  
  public function setSamplingPercent($samplingPercent)
  {
    $this->samplingPercent = $samplingPercent;
  }
  
  public function getSamplingPercent()
  {
    return $this->samplingPercent;
  }
}


class_alias(GoogleCloudDataplexV1DataScanEventDataProfileAppliedConfigs::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanEventDataProfileAppliedConfigs');
