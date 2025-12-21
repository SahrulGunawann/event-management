<?php


namespace Google\Service\Monitoring;

class RequestBasedSli extends \Google\Model
{
  protected $distributionCutType = DistributionCut::class;
  protected $distributionCutDataType = '';
  protected $goodTotalRatioType = TimeSeriesRatio::class;
  protected $goodTotalRatioDataType = '';

  
  public function setDistributionCut(DistributionCut $distributionCut)
  {
    $this->distributionCut = $distributionCut;
  }
  
  public function getDistributionCut()
  {
    return $this->distributionCut;
  }
  
  public function setGoodTotalRatio(TimeSeriesRatio $goodTotalRatio)
  {
    $this->goodTotalRatio = $goodTotalRatio;
  }
  
  public function getGoodTotalRatio()
  {
    return $this->goodTotalRatio;
  }
}


class_alias(RequestBasedSli::class, 'Google_Service_Monitoring_RequestBasedSli');
