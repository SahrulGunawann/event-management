<?php


namespace Google\Service\AdExchangeBuyerII;

class CalloutStatusRow extends \Google\Model
{
  
  public $calloutStatusId;
  protected $impressionCountType = MetricValue::class;
  protected $impressionCountDataType = '';
  protected $rowDimensionsType = RowDimensions::class;
  protected $rowDimensionsDataType = '';

  
  public function setCalloutStatusId($calloutStatusId)
  {
    $this->calloutStatusId = $calloutStatusId;
  }
  
  public function getCalloutStatusId()
  {
    return $this->calloutStatusId;
  }
  
  public function setImpressionCount(MetricValue $impressionCount)
  {
    $this->impressionCount = $impressionCount;
  }
  
  public function getImpressionCount()
  {
    return $this->impressionCount;
  }
  
  public function setRowDimensions(RowDimensions $rowDimensions)
  {
    $this->rowDimensions = $rowDimensions;
  }
  
  public function getRowDimensions()
  {
    return $this->rowDimensions;
  }
}


class_alias(CalloutStatusRow::class, 'Google_Service_AdExchangeBuyerII_CalloutStatusRow');
