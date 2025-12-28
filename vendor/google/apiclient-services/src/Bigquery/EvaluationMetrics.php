<?php


namespace Google\Service\Bigquery;

class EvaluationMetrics extends \Google\Model
{
  protected $arimaForecastingMetricsType = ArimaForecastingMetrics::class;
  protected $arimaForecastingMetricsDataType = '';
  protected $binaryClassificationMetricsType = BinaryClassificationMetrics::class;
  protected $binaryClassificationMetricsDataType = '';
  protected $clusteringMetricsType = ClusteringMetrics::class;
  protected $clusteringMetricsDataType = '';
  protected $dimensionalityReductionMetricsType = DimensionalityReductionMetrics::class;
  protected $dimensionalityReductionMetricsDataType = '';
  protected $multiClassClassificationMetricsType = MultiClassClassificationMetrics::class;
  protected $multiClassClassificationMetricsDataType = '';
  protected $rankingMetricsType = RankingMetrics::class;
  protected $rankingMetricsDataType = '';
  protected $regressionMetricsType = RegressionMetrics::class;
  protected $regressionMetricsDataType = '';

  
  public function setArimaForecastingMetrics(ArimaForecastingMetrics $arimaForecastingMetrics)
  {
    $this->arimaForecastingMetrics = $arimaForecastingMetrics;
  }
  
  public function getArimaForecastingMetrics()
  {
    return $this->arimaForecastingMetrics;
  }
  
  public function setBinaryClassificationMetrics(BinaryClassificationMetrics $binaryClassificationMetrics)
  {
    $this->binaryClassificationMetrics = $binaryClassificationMetrics;
  }
  
  public function getBinaryClassificationMetrics()
  {
    return $this->binaryClassificationMetrics;
  }
  
  public function setClusteringMetrics(ClusteringMetrics $clusteringMetrics)
  {
    $this->clusteringMetrics = $clusteringMetrics;
  }
  
  public function getClusteringMetrics()
  {
    return $this->clusteringMetrics;
  }
  
  public function setDimensionalityReductionMetrics(DimensionalityReductionMetrics $dimensionalityReductionMetrics)
  {
    $this->dimensionalityReductionMetrics = $dimensionalityReductionMetrics;
  }
  
  public function getDimensionalityReductionMetrics()
  {
    return $this->dimensionalityReductionMetrics;
  }
  
  public function setMultiClassClassificationMetrics(MultiClassClassificationMetrics $multiClassClassificationMetrics)
  {
    $this->multiClassClassificationMetrics = $multiClassClassificationMetrics;
  }
  
  public function getMultiClassClassificationMetrics()
  {
    return $this->multiClassClassificationMetrics;
  }
  
  public function setRankingMetrics(RankingMetrics $rankingMetrics)
  {
    $this->rankingMetrics = $rankingMetrics;
  }
  
  public function getRankingMetrics()
  {
    return $this->rankingMetrics;
  }
  
  public function setRegressionMetrics(RegressionMetrics $regressionMetrics)
  {
    $this->regressionMetrics = $regressionMetrics;
  }
  
  public function getRegressionMetrics()
  {
    return $this->regressionMetrics;
  }
}


class_alias(EvaluationMetrics::class, 'Google_Service_Bigquery_EvaluationMetrics');
