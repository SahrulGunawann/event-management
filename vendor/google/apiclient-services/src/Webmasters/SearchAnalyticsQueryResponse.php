<?php


namespace Google\Service\Webmasters;

class SearchAnalyticsQueryResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  public $responseAggregationType;
  protected $rowsType = ApiDataRow::class;
  protected $rowsDataType = 'array';

  public function setResponseAggregationType($responseAggregationType)
  {
    $this->responseAggregationType = $responseAggregationType;
  }
  public function getResponseAggregationType()
  {
    return $this->responseAggregationType;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(SearchAnalyticsQueryResponse::class, 'Google_Service_Webmasters_SearchAnalyticsQueryResponse');
