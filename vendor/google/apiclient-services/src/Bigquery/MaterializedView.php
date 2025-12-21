<?php


namespace Google\Service\Bigquery;

class MaterializedView extends \Google\Model
{
  
  public const REJECTED_REASON_REJECTED_REASON_UNSPECIFIED = 'REJECTED_REASON_UNSPECIFIED';
  
  public const REJECTED_REASON_NO_DATA = 'NO_DATA';
  
  public const REJECTED_REASON_COST = 'COST';
  
  public const REJECTED_REASON_BASE_TABLE_TRUNCATED = 'BASE_TABLE_TRUNCATED';
  
  public const REJECTED_REASON_BASE_TABLE_DATA_CHANGE = 'BASE_TABLE_DATA_CHANGE';
  
  public const REJECTED_REASON_BASE_TABLE_PARTITION_EXPIRATION_CHANGE = 'BASE_TABLE_PARTITION_EXPIRATION_CHANGE';
  
  public const REJECTED_REASON_BASE_TABLE_EXPIRED_PARTITION = 'BASE_TABLE_EXPIRED_PARTITION';
  
  public const REJECTED_REASON_BASE_TABLE_INCOMPATIBLE_METADATA_CHANGE = 'BASE_TABLE_INCOMPATIBLE_METADATA_CHANGE';
  
  public const REJECTED_REASON_TIME_ZONE = 'TIME_ZONE';
  
  public const REJECTED_REASON_OUT_OF_TIME_TRAVEL_WINDOW = 'OUT_OF_TIME_TRAVEL_WINDOW';
  
  public const REJECTED_REASON_BASE_TABLE_FINE_GRAINED_SECURITY_POLICY = 'BASE_TABLE_FINE_GRAINED_SECURITY_POLICY';
  
  public const REJECTED_REASON_BASE_TABLE_TOO_STALE = 'BASE_TABLE_TOO_STALE';
  
  public $chosen;
  
  public $estimatedBytesSaved;
  
  public $rejectedReason;
  protected $tableReferenceType = TableReference::class;
  protected $tableReferenceDataType = '';

  
  public function setChosen($chosen)
  {
    $this->chosen = $chosen;
  }
  
  public function getChosen()
  {
    return $this->chosen;
  }
  
  public function setEstimatedBytesSaved($estimatedBytesSaved)
  {
    $this->estimatedBytesSaved = $estimatedBytesSaved;
  }
  
  public function getEstimatedBytesSaved()
  {
    return $this->estimatedBytesSaved;
  }
  
  public function setRejectedReason($rejectedReason)
  {
    $this->rejectedReason = $rejectedReason;
  }
  
  public function getRejectedReason()
  {
    return $this->rejectedReason;
  }
  
  public function setTableReference(TableReference $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
}


class_alias(MaterializedView::class, 'Google_Service_Bigquery_MaterializedView');
