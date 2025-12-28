<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1SearchDocumentsRequest extends \Google\Collection
{
  
  public const TOTAL_RESULT_SIZE_TOTAL_RESULT_SIZE_UNSPECIFIED = 'TOTAL_RESULT_SIZE_UNSPECIFIED';
  
  public const TOTAL_RESULT_SIZE_ESTIMATED_SIZE = 'ESTIMATED_SIZE';
  
  public const TOTAL_RESULT_SIZE_ACTUAL_SIZE = 'ACTUAL_SIZE';
  protected $collection_key = 'histogramQueries';
  protected $documentQueryType = GoogleCloudContentwarehouseV1DocumentQuery::class;
  protected $documentQueryDataType = '';
  protected $histogramQueriesType = GoogleCloudContentwarehouseV1HistogramQuery::class;
  protected $histogramQueriesDataType = 'array';
  
  public $offset;
  
  public $orderBy;
  
  public $pageSize;
  
  public $pageToken;
  
  public $qaSizeLimit;
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';
  
  public $requireTotalSize;
  
  public $totalResultSize;

  
  public function setDocumentQuery(GoogleCloudContentwarehouseV1DocumentQuery $documentQuery)
  {
    $this->documentQuery = $documentQuery;
  }
  
  public function getDocumentQuery()
  {
    return $this->documentQuery;
  }
  
  public function setHistogramQueries($histogramQueries)
  {
    $this->histogramQueries = $histogramQueries;
  }
  
  public function getHistogramQueries()
  {
    return $this->histogramQueries;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setQaSizeLimit($qaSizeLimit)
  {
    $this->qaSizeLimit = $qaSizeLimit;
  }
  
  public function getQaSizeLimit()
  {
    return $this->qaSizeLimit;
  }
  
  public function setRequestMetadata(GoogleCloudContentwarehouseV1RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
  
  public function setRequireTotalSize($requireTotalSize)
  {
    $this->requireTotalSize = $requireTotalSize;
  }
  
  public function getRequireTotalSize()
  {
    return $this->requireTotalSize;
  }
  
  public function setTotalResultSize($totalResultSize)
  {
    $this->totalResultSize = $totalResultSize;
  }
  
  public function getTotalResultSize()
  {
    return $this->totalResultSize;
  }
}


class_alias(GoogleCloudContentwarehouseV1SearchDocumentsRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1SearchDocumentsRequest');
