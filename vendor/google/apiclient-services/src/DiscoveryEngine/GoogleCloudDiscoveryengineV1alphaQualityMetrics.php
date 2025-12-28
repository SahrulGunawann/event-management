<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaQualityMetrics extends \Google\Model
{
  protected $docNdcgType = GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class;
  protected $docNdcgDataType = '';
  protected $docPrecisionType = GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class;
  protected $docPrecisionDataType = '';
  protected $docRecallType = GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class;
  protected $docRecallDataType = '';
  protected $pageNdcgType = GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class;
  protected $pageNdcgDataType = '';
  protected $pageRecallType = GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics::class;
  protected $pageRecallDataType = '';

  
  public function setDocNdcg(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics $docNdcg)
  {
    $this->docNdcg = $docNdcg;
  }
  
  public function getDocNdcg()
  {
    return $this->docNdcg;
  }
  
  public function setDocPrecision(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics $docPrecision)
  {
    $this->docPrecision = $docPrecision;
  }
  
  public function getDocPrecision()
  {
    return $this->docPrecision;
  }
  
  public function setDocRecall(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics $docRecall)
  {
    $this->docRecall = $docRecall;
  }
  
  public function getDocRecall()
  {
    return $this->docRecall;
  }
  
  public function setPageNdcg(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics $pageNdcg)
  {
    $this->pageNdcg = $pageNdcg;
  }
  
  public function getPageNdcg()
  {
    return $this->pageNdcg;
  }
  
  public function setPageRecall(GoogleCloudDiscoveryengineV1alphaQualityMetricsTopkMetrics $pageRecall)
  {
    $this->pageRecall = $pageRecall;
  }
  
  public function getPageRecall()
  {
    return $this->pageRecall;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaQualityMetrics::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaQualityMetrics');
