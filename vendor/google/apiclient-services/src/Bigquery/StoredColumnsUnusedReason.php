<?php


namespace Google\Service\Bigquery;

class StoredColumnsUnusedReason extends \Google\Collection
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_STORED_COLUMNS_COVER_INSUFFICIENT = 'STORED_COLUMNS_COVER_INSUFFICIENT';
  
  public const CODE_BASE_TABLE_HAS_RLS = 'BASE_TABLE_HAS_RLS';
  
  public const CODE_BASE_TABLE_HAS_CLS = 'BASE_TABLE_HAS_CLS';
  
  public const CODE_UNSUPPORTED_PREFILTER = 'UNSUPPORTED_PREFILTER';
  
  public const CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const CODE_OTHER_REASON = 'OTHER_REASON';
  protected $collection_key = 'uncoveredColumns';
  
  public $code;
  
  public $message;
  
  public $uncoveredColumns;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setUncoveredColumns($uncoveredColumns)
  {
    $this->uncoveredColumns = $uncoveredColumns;
  }
  
  public function getUncoveredColumns()
  {
    return $this->uncoveredColumns;
  }
}


class_alias(StoredColumnsUnusedReason::class, 'Google_Service_Bigquery_StoredColumnsUnusedReason');
