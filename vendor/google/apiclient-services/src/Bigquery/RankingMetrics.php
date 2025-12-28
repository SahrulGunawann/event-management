<?php


namespace Google\Service\Bigquery;

class RankingMetrics extends \Google\Model
{
  
  public $averageRank;
  
  public $meanAveragePrecision;
  
  public $meanSquaredError;
  
  public $normalizedDiscountedCumulativeGain;

  public function setAverageRank($averageRank)
  {
    $this->averageRank = $averageRank;
  }
  public function getAverageRank()
  {
    return $this->averageRank;
  }
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
  public function setMeanSquaredError($meanSquaredError)
  {
    $this->meanSquaredError = $meanSquaredError;
  }
  public function getMeanSquaredError()
  {
    return $this->meanSquaredError;
  }
  public function setNormalizedDiscountedCumulativeGain($normalizedDiscountedCumulativeGain)
  {
    $this->normalizedDiscountedCumulativeGain = $normalizedDiscountedCumulativeGain;
  }
  public function getNormalizedDiscountedCumulativeGain()
  {
    return $this->normalizedDiscountedCumulativeGain;
  }
}


class_alias(RankingMetrics::class, 'Google_Service_Bigquery_RankingMetrics');
