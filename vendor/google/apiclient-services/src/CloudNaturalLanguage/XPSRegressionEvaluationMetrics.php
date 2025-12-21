<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSRegressionEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'regressionMetricsEntries';
  
  public $meanAbsoluteError;
  
  public $meanAbsolutePercentageError;
  
  public $rSquared;
  protected $regressionMetricsEntriesType = XPSRegressionMetricsEntry::class;
  protected $regressionMetricsEntriesDataType = 'array';
  
  public $rootMeanSquaredError;
  
  public $rootMeanSquaredLogError;

  
  public function setMeanAbsoluteError($meanAbsoluteError)
  {
    $this->meanAbsoluteError = $meanAbsoluteError;
  }
  
  public function getMeanAbsoluteError()
  {
    return $this->meanAbsoluteError;
  }
  
  public function setMeanAbsolutePercentageError($meanAbsolutePercentageError)
  {
    $this->meanAbsolutePercentageError = $meanAbsolutePercentageError;
  }
  
  public function getMeanAbsolutePercentageError()
  {
    return $this->meanAbsolutePercentageError;
  }
  
  public function setRSquared($rSquared)
  {
    $this->rSquared = $rSquared;
  }
  
  public function getRSquared()
  {
    return $this->rSquared;
  }
  
  public function setRegressionMetricsEntries($regressionMetricsEntries)
  {
    $this->regressionMetricsEntries = $regressionMetricsEntries;
  }
  
  public function getRegressionMetricsEntries()
  {
    return $this->regressionMetricsEntries;
  }
  
  public function setRootMeanSquaredError($rootMeanSquaredError)
  {
    $this->rootMeanSquaredError = $rootMeanSquaredError;
  }
  
  public function getRootMeanSquaredError()
  {
    return $this->rootMeanSquaredError;
  }
  
  public function setRootMeanSquaredLogError($rootMeanSquaredLogError)
  {
    $this->rootMeanSquaredLogError = $rootMeanSquaredLogError;
  }
  
  public function getRootMeanSquaredLogError()
  {
    return $this->rootMeanSquaredLogError;
  }
}


class_alias(XPSRegressionEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSRegressionEvaluationMetrics');
