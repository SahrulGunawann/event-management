<?php


namespace Google\Service\AdExchangeBuyerII;

class NonBillableWinningBidStatusRow extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_AD_NOT_RENDERED = 'AD_NOT_RENDERED';
  
  public const STATUS_INVALID_IMPRESSION = 'INVALID_IMPRESSION';
  
  public const STATUS_FATAL_VAST_ERROR = 'FATAL_VAST_ERROR';
  
  public const STATUS_LOST_IN_MEDIATION = 'LOST_IN_MEDIATION';
  
  public const STATUS_OVERDELIVERED_IMPRESSION = 'OVERDELIVERED_IMPRESSION';
  protected $bidCountType = MetricValue::class;
  protected $bidCountDataType = '';
  protected $rowDimensionsType = RowDimensions::class;
  protected $rowDimensionsDataType = '';
  
  public $status;

  
  public function setBidCount(MetricValue $bidCount)
  {
    $this->bidCount = $bidCount;
  }
  
  public function getBidCount()
  {
    return $this->bidCount;
  }
  
  public function setRowDimensions(RowDimensions $rowDimensions)
  {
    $this->rowDimensions = $rowDimensions;
  }
  
  public function getRowDimensions()
  {
    return $this->rowDimensions;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(NonBillableWinningBidStatusRow::class, 'Google_Service_AdExchangeBuyerII_NonBillableWinningBidStatusRow');
