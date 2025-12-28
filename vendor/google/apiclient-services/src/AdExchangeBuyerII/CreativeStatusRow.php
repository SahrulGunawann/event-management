<?php


namespace Google\Service\AdExchangeBuyerII;

class CreativeStatusRow extends \Google\Model
{
  protected $bidCountType = MetricValue::class;
  protected $bidCountDataType = '';
  
  public $creativeStatusId;
  protected $rowDimensionsType = RowDimensions::class;
  protected $rowDimensionsDataType = '';

  
  public function setBidCount(MetricValue $bidCount)
  {
    $this->bidCount = $bidCount;
  }
  
  public function getBidCount()
  {
    return $this->bidCount;
  }
  
  public function setCreativeStatusId($creativeStatusId)
  {
    $this->creativeStatusId = $creativeStatusId;
  }
  
  public function getCreativeStatusId()
  {
    return $this->creativeStatusId;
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


class_alias(CreativeStatusRow::class, 'Google_Service_AdExchangeBuyerII_CreativeStatusRow');
