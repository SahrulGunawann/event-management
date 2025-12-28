<?php


namespace Google\Service\AdExchangeBuyerII;

class ImpressionMetricsRow extends \Google\Model
{
  protected $availableImpressionsType = MetricValue::class;
  protected $availableImpressionsDataType = '';
  protected $bidRequestsType = MetricValue::class;
  protected $bidRequestsDataType = '';
  protected $inventoryMatchesType = MetricValue::class;
  protected $inventoryMatchesDataType = '';
  protected $responsesWithBidsType = MetricValue::class;
  protected $responsesWithBidsDataType = '';
  protected $rowDimensionsType = RowDimensions::class;
  protected $rowDimensionsDataType = '';
  protected $successfulResponsesType = MetricValue::class;
  protected $successfulResponsesDataType = '';

  
  public function setAvailableImpressions(MetricValue $availableImpressions)
  {
    $this->availableImpressions = $availableImpressions;
  }
  
  public function getAvailableImpressions()
  {
    return $this->availableImpressions;
  }
  
  public function setBidRequests(MetricValue $bidRequests)
  {
    $this->bidRequests = $bidRequests;
  }
  
  public function getBidRequests()
  {
    return $this->bidRequests;
  }
  
  public function setInventoryMatches(MetricValue $inventoryMatches)
  {
    $this->inventoryMatches = $inventoryMatches;
  }
  
  public function getInventoryMatches()
  {
    return $this->inventoryMatches;
  }
  
  public function setResponsesWithBids(MetricValue $responsesWithBids)
  {
    $this->responsesWithBids = $responsesWithBids;
  }
  
  public function getResponsesWithBids()
  {
    return $this->responsesWithBids;
  }
  
  public function setRowDimensions(RowDimensions $rowDimensions)
  {
    $this->rowDimensions = $rowDimensions;
  }
  
  public function getRowDimensions()
  {
    return $this->rowDimensions;
  }
  
  public function setSuccessfulResponses(MetricValue $successfulResponses)
  {
    $this->successfulResponses = $successfulResponses;
  }
  
  public function getSuccessfulResponses()
  {
    return $this->successfulResponses;
  }
}


class_alias(ImpressionMetricsRow::class, 'Google_Service_AdExchangeBuyerII_ImpressionMetricsRow');
