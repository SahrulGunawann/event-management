<?php


namespace Google\Service\AdExchangeBuyerII;

class BidMetricsRow extends \Google\Model
{
  protected $bidsType = MetricValue::class;
  protected $bidsDataType = '';
  protected $bidsInAuctionType = MetricValue::class;
  protected $bidsInAuctionDataType = '';
  protected $billedImpressionsType = MetricValue::class;
  protected $billedImpressionsDataType = '';
  protected $impressionsWonType = MetricValue::class;
  protected $impressionsWonDataType = '';
  protected $measurableImpressionsType = MetricValue::class;
  protected $measurableImpressionsDataType = '';
  protected $reachedQueriesType = MetricValue::class;
  protected $reachedQueriesDataType = '';
  protected $rowDimensionsType = RowDimensions::class;
  protected $rowDimensionsDataType = '';
  protected $viewableImpressionsType = MetricValue::class;
  protected $viewableImpressionsDataType = '';

  
  public function setBids(MetricValue $bids)
  {
    $this->bids = $bids;
  }
  
  public function getBids()
  {
    return $this->bids;
  }
  
  public function setBidsInAuction(MetricValue $bidsInAuction)
  {
    $this->bidsInAuction = $bidsInAuction;
  }
  
  public function getBidsInAuction()
  {
    return $this->bidsInAuction;
  }
  
  public function setBilledImpressions(MetricValue $billedImpressions)
  {
    $this->billedImpressions = $billedImpressions;
  }
  
  public function getBilledImpressions()
  {
    return $this->billedImpressions;
  }
  
  public function setImpressionsWon(MetricValue $impressionsWon)
  {
    $this->impressionsWon = $impressionsWon;
  }
  
  public function getImpressionsWon()
  {
    return $this->impressionsWon;
  }
  
  public function setMeasurableImpressions(MetricValue $measurableImpressions)
  {
    $this->measurableImpressions = $measurableImpressions;
  }
  
  public function getMeasurableImpressions()
  {
    return $this->measurableImpressions;
  }
  
  public function setReachedQueries(MetricValue $reachedQueries)
  {
    $this->reachedQueries = $reachedQueries;
  }
  
  public function getReachedQueries()
  {
    return $this->reachedQueries;
  }
  
  public function setRowDimensions(RowDimensions $rowDimensions)
  {
    $this->rowDimensions = $rowDimensions;
  }
  
  public function getRowDimensions()
  {
    return $this->rowDimensions;
  }
  
  public function setViewableImpressions(MetricValue $viewableImpressions)
  {
    $this->viewableImpressions = $viewableImpressions;
  }
  
  public function getViewableImpressions()
  {
    return $this->viewableImpressions;
  }
}


class_alias(BidMetricsRow::class, 'Google_Service_AdExchangeBuyerII_BidMetricsRow');
