<?php


namespace Google\Service\Bigquery;

class IndexUnusedReason extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_INDEX_CONFIG_NOT_AVAILABLE = 'INDEX_CONFIG_NOT_AVAILABLE';
  
  public const CODE_PENDING_INDEX_CREATION = 'PENDING_INDEX_CREATION';
  
  public const CODE_BASE_TABLE_TRUNCATED = 'BASE_TABLE_TRUNCATED';
  
  public const CODE_INDEX_CONFIG_MODIFIED = 'INDEX_CONFIG_MODIFIED';
  
  public const CODE_TIME_TRAVEL_QUERY = 'TIME_TRAVEL_QUERY';
  
  public const CODE_NO_PRUNING_POWER = 'NO_PRUNING_POWER';
  
  public const CODE_UNINDEXED_SEARCH_FIELDS = 'UNINDEXED_SEARCH_FIELDS';
  
  public const CODE_UNSUPPORTED_SEARCH_PATTERN = 'UNSUPPORTED_SEARCH_PATTERN';
  
  public const CODE_OPTIMIZED_WITH_MATERIALIZED_VIEW = 'OPTIMIZED_WITH_MATERIALIZED_VIEW';
  
  public const CODE_SECURED_BY_DATA_MASKING = 'SECURED_BY_DATA_MASKING';
  
  public const CODE_MISMATCHED_TEXT_ANALYZER = 'MISMATCHED_TEXT_ANALYZER';
  
  public const CODE_BASE_TABLE_TOO_SMALL = 'BASE_TABLE_TOO_SMALL';
  
  public const CODE_BASE_TABLE_TOO_LARGE = 'BASE_TABLE_TOO_LARGE';
  
  public const CODE_ESTIMATED_PERFORMANCE_GAIN_TOO_LOW = 'ESTIMATED_PERFORMANCE_GAIN_TOO_LOW';
  
  public const CODE_COLUMN_METADATA_INDEX_NOT_USED = 'COLUMN_METADATA_INDEX_NOT_USED';
  
  public const CODE_NOT_SUPPORTED_IN_STANDARD_EDITION = 'NOT_SUPPORTED_IN_STANDARD_EDITION';
  
  public const CODE_INDEX_SUPPRESSED_BY_FUNCTION_OPTION = 'INDEX_SUPPRESSED_BY_FUNCTION_OPTION';
  
  public const CODE_QUERY_CACHE_HIT = 'QUERY_CACHE_HIT';
  
  public const CODE_STALE_INDEX = 'STALE_INDEX';
  
  public const CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const CODE_OTHER_REASON = 'OTHER_REASON';
  protected $baseTableType = TableReference::class;
  protected $baseTableDataType = '';
  
  public $code;
  
  public $indexName;
  
  public $message;

  
  public function setBaseTable(TableReference $baseTable)
  {
    $this->baseTable = $baseTable;
  }
  
  public function getBaseTable()
  {
    return $this->baseTable;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setIndexName($indexName)
  {
    $this->indexName = $indexName;
  }
  
  public function getIndexName()
  {
    return $this->indexName;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(IndexUnusedReason::class, 'Google_Service_Bigquery_IndexUnusedReason');
