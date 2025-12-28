<?php


namespace Google\Service\Bigquery;

class ArimaFittingMetrics extends \Google\Model
{
  
  public $aic;
  
  public $logLikelihood;
  
  public $variance;

  public function setAic($aic)
  {
    $this->aic = $aic;
  }
  public function getAic()
  {
    return $this->aic;
  }
  public function setLogLikelihood($logLikelihood)
  {
    $this->logLikelihood = $logLikelihood;
  }
  public function getLogLikelihood()
  {
    return $this->logLikelihood;
  }
  public function setVariance($variance)
  {
    $this->variance = $variance;
  }
  public function getVariance()
  {
    return $this->variance;
  }
}


class_alias(ArimaFittingMetrics::class, 'Google_Service_Bigquery_ArimaFittingMetrics');
