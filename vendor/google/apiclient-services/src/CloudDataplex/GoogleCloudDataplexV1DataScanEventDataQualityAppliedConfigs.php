<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanEventDataQualityAppliedConfigs extends \Google\Model
{
  
  public $rowFilterApplied;
  
  public $samplingPercent;

  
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


class_alias(GoogleCloudDataplexV1DataScanEventDataQualityAppliedConfigs::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanEventDataQualityAppliedConfigs');
