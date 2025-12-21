<?php


namespace Google\Service\SearchConsole;

class SearchAnalyticsQueryResponse extends \Google\Collection
{
  public const RESPONSE_AGGREGATION_TYPE_AUTO = 'AUTO';
  public const RESPONSE_AGGREGATION_TYPE_BY_PROPERTY = 'BY_PROPERTY';
  public const RESPONSE_AGGREGATION_TYPE_BY_PAGE = 'BY_PAGE';
  public const RESPONSE_AGGREGATION_TYPE_BY_NEWS_SHOWCASE_PANEL = 'BY_NEWS_SHOWCASE_PANEL';
  protected $collection_key = 'rows';
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  
  public $responseAggregationType;
  protected $rowsType = ApiDataRow::class;
  protected $rowsDataType = 'array';

  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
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


class_alias(SearchAnalyticsQueryResponse::class, 'Google_Service_SearchConsole_SearchAnalyticsQueryResponse');
