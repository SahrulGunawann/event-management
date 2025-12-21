<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics extends \Google\Model
{
  
  public $top1;
  
  public $top10;
  
  public $top3;
  
  public $top5;

  public function setTop1($top1)
  {
    $this->top1 = $top1;
  }
  public function getTop1()
  {
    return $this->top1;
  }
  public function setTop10($top10)
  {
    $this->top10 = $top10;
  }
  public function getTop10()
  {
    return $this->top10;
  }
  public function setTop3($top3)
  {
    $this->top3 = $top3;
  }
  public function getTop3()
  {
    return $this->top3;
  }
  public function setTop5($top5)
  {
    $this->top5 = $top5;
  }
  public function getTop5()
  {
    return $this->top5;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics');
