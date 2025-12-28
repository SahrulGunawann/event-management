<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaQualityMetrics extends \Google\Model
{
  protected $docNdcgType = GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics::class;
  protected $docNdcgDataType = '';
  protected $docPrecisionType = GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics::class;
  protected $docPrecisionDataType = '';
  protected $docRecallType = GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics::class;
  protected $docRecallDataType = '';
  protected $pageNdcgType = GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics::class;
  protected $pageNdcgDataType = '';
  protected $pageRecallType = GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics::class;
  protected $pageRecallDataType = '';

  
  public function setDocNdcg(GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics $docNdcg)
  {
    $this->docNdcg = $docNdcg;
  }
  
  public function getDocNdcg()
  {
    return $this->docNdcg;
  }
  
  public function setDocPrecision(GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics $docPrecision)
  {
    $this->docPrecision = $docPrecision;
  }
  
  public function getDocPrecision()
  {
    return $this->docPrecision;
  }
  
  public function setDocRecall(GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics $docRecall)
  {
    $this->docRecall = $docRecall;
  }
  
  public function getDocRecall()
  {
    return $this->docRecall;
  }
  
  public function setPageNdcg(GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics $pageNdcg)
  {
    $this->pageNdcg = $pageNdcg;
  }
  
  public function getPageNdcg()
  {
    return $this->pageNdcg;
  }
  
  public function setPageRecall(GoogleCloudDiscoveryengineV1betaQualityMetricsTopkMetrics $pageRecall)
  {
    $this->pageRecall = $pageRecall;
  }
  
  public function getPageRecall()
  {
    return $this->pageRecall;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaQualityMetrics::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaQualityMetrics');
