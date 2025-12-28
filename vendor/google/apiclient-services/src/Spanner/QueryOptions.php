<?php


namespace Google\Service\Spanner;

class QueryOptions extends \Google\Model
{
  
  public $optimizerStatisticsPackage;
  
  public $optimizerVersion;

  
  public function setOptimizerStatisticsPackage($optimizerStatisticsPackage)
  {
    $this->optimizerStatisticsPackage = $optimizerStatisticsPackage;
  }
  
  public function getOptimizerStatisticsPackage()
  {
    return $this->optimizerStatisticsPackage;
  }
  
  public function setOptimizerVersion($optimizerVersion)
  {
    $this->optimizerVersion = $optimizerVersion;
  }
  
  public function getOptimizerVersion()
  {
    return $this->optimizerVersion;
  }
}


class_alias(QueryOptions::class, 'Google_Service_Spanner_QueryOptions');
