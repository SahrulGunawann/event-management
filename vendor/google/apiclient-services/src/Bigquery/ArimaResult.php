<?php


namespace Google\Service\Bigquery;

class ArimaResult extends \Google\Collection
{
  protected $collection_key = 'seasonalPeriods';
  protected $arimaModelInfoType = ArimaModelInfo::class;
  protected $arimaModelInfoDataType = 'array';
  
  public $seasonalPeriods;

  
  public function setArimaModelInfo($arimaModelInfo)
  {
    $this->arimaModelInfo = $arimaModelInfo;
  }
  
  public function getArimaModelInfo()
  {
    return $this->arimaModelInfo;
  }
  
  public function setSeasonalPeriods($seasonalPeriods)
  {
    $this->seasonalPeriods = $seasonalPeriods;
  }
  
  public function getSeasonalPeriods()
  {
    return $this->seasonalPeriods;
  }
}


class_alias(ArimaResult::class, 'Google_Service_Bigquery_ArimaResult');
