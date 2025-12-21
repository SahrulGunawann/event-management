<?php


namespace Google\Service\AdExchangeBuyerII;

class ListImpressionMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'impressionMetricsRows';
  protected $impressionMetricsRowsType = ImpressionMetricsRow::class;
  protected $impressionMetricsRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setImpressionMetricsRows($impressionMetricsRows)
  {
    $this->impressionMetricsRows = $impressionMetricsRows;
  }
  
  public function getImpressionMetricsRows()
  {
    return $this->impressionMetricsRows;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListImpressionMetricsResponse::class, 'Google_Service_AdExchangeBuyerII_ListImpressionMetricsResponse');
