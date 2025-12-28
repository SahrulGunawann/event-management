<?php


namespace Google\Service\Bigquery;

class DataMaskingStatistics extends \Google\Model
{
  
  public $dataMaskingApplied;

  
  public function setDataMaskingApplied($dataMaskingApplied)
  {
    $this->dataMaskingApplied = $dataMaskingApplied;
  }
  
  public function getDataMaskingApplied()
  {
    return $this->dataMaskingApplied;
  }
}


class_alias(DataMaskingStatistics::class, 'Google_Service_Bigquery_DataMaskingStatistics');
