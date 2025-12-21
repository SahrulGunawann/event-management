<?php


namespace Google\Service\Bigquery;

class TableMetadataCacheUsage extends \Google\Model
{
  
  public const UNUSED_REASON_UNUSED_REASON_UNSPECIFIED = 'UNUSED_REASON_UNSPECIFIED';
  
  public const UNUSED_REASON_EXCEEDED_MAX_STALENESS = 'EXCEEDED_MAX_STALENESS';
  
  public const UNUSED_REASON_METADATA_CACHING_NOT_ENABLED = 'METADATA_CACHING_NOT_ENABLED';
  
  public const UNUSED_REASON_OTHER_REASON = 'OTHER_REASON';
  
  public $explanation;
  protected $pruningStatsType = PruningStats::class;
  protected $pruningStatsDataType = '';
  
  public $staleness;
  protected $tableReferenceType = TableReference::class;
  protected $tableReferenceDataType = '';
  
  public $tableType;
  
  public $unusedReason;

  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setPruningStats(PruningStats $pruningStats)
  {
    $this->pruningStats = $pruningStats;
  }
  
  public function getPruningStats()
  {
    return $this->pruningStats;
  }
  
  public function setStaleness($staleness)
  {
    $this->staleness = $staleness;
  }
  
  public function getStaleness()
  {
    return $this->staleness;
  }
  
  public function setTableReference(TableReference $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
  
  public function setTableType($tableType)
  {
    $this->tableType = $tableType;
  }
  
  public function getTableType()
  {
    return $this->tableType;
  }
  
  public function setUnusedReason($unusedReason)
  {
    $this->unusedReason = $unusedReason;
  }
  
  public function getUnusedReason()
  {
    return $this->unusedReason;
  }
}


class_alias(TableMetadataCacheUsage::class, 'Google_Service_Bigquery_TableMetadataCacheUsage');
