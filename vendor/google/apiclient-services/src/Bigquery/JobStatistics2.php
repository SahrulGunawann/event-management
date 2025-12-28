<?php


namespace Google\Service\Bigquery;

class JobStatistics2 extends \Google\Collection
{
  protected $collection_key = 'undeclaredQueryParameters';
  protected $biEngineStatisticsType = BiEngineStatistics::class;
  protected $biEngineStatisticsDataType = '';
  
  public $billingTier;
  
  public $cacheHit;
  protected $dclTargetDatasetType = DatasetReference::class;
  protected $dclTargetDatasetDataType = '';
  protected $dclTargetTableType = TableReference::class;
  protected $dclTargetTableDataType = '';
  protected $dclTargetViewType = TableReference::class;
  protected $dclTargetViewDataType = '';
  
  public $ddlAffectedRowAccessPolicyCount;
  protected $ddlDestinationTableType = TableReference::class;
  protected $ddlDestinationTableDataType = '';
  
  public $ddlOperationPerformed;
  protected $ddlTargetDatasetType = DatasetReference::class;
  protected $ddlTargetDatasetDataType = '';
  protected $ddlTargetRoutineType = RoutineReference::class;
  protected $ddlTargetRoutineDataType = '';
  protected $ddlTargetRowAccessPolicyType = RowAccessPolicyReference::class;
  protected $ddlTargetRowAccessPolicyDataType = '';
  protected $ddlTargetTableType = TableReference::class;
  protected $ddlTargetTableDataType = '';
  protected $dmlStatsType = DmlStatistics::class;
  protected $dmlStatsDataType = '';
  
  public $estimatedBytesProcessed;
  protected $exportDataStatisticsType = ExportDataStatistics::class;
  protected $exportDataStatisticsDataType = '';
  protected $externalServiceCostsType = ExternalServiceCost::class;
  protected $externalServiceCostsDataType = 'array';
  protected $incrementalResultStatsType = IncrementalResultStats::class;
  protected $incrementalResultStatsDataType = '';
  protected $loadQueryStatisticsType = LoadQueryStatistics::class;
  protected $loadQueryStatisticsDataType = '';
  protected $materializedViewStatisticsType = MaterializedViewStatistics::class;
  protected $materializedViewStatisticsDataType = '';
  protected $metadataCacheStatisticsType = MetadataCacheStatistics::class;
  protected $metadataCacheStatisticsDataType = '';
  protected $mlStatisticsType = MlStatistics::class;
  protected $mlStatisticsDataType = '';
  protected $modelTrainingType = BigQueryModelTraining::class;
  protected $modelTrainingDataType = '';
  
  public $modelTrainingCurrentIteration;
  
  public $modelTrainingExpectedTotalIteration;
  
  public $numDmlAffectedRows;
  protected $performanceInsightsType = PerformanceInsights::class;
  protected $performanceInsightsDataType = '';
  protected $queryInfoType = QueryInfo::class;
  protected $queryInfoDataType = '';
  protected $queryPlanType = ExplainQueryStage::class;
  protected $queryPlanDataType = 'array';
  protected $referencedRoutinesType = RoutineReference::class;
  protected $referencedRoutinesDataType = 'array';
  protected $referencedTablesType = TableReference::class;
  protected $referencedTablesDataType = 'array';
  protected $reservationUsageType = JobStatistics2ReservationUsage::class;
  protected $reservationUsageDataType = 'array';
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  protected $searchStatisticsType = SearchStatistics::class;
  protected $searchStatisticsDataType = '';
  protected $sparkStatisticsType = SparkStatistics::class;
  protected $sparkStatisticsDataType = '';
  
  public $statementType;
  protected $timelineType = QueryTimelineSample::class;
  protected $timelineDataType = 'array';
  
  public $totalBytesBilled;
  
  public $totalBytesProcessed;
  
  public $totalBytesProcessedAccuracy;
  
  public $totalPartitionsProcessed;
  
  public $totalServicesSkuSlotMs;
  
  public $totalSlotMs;
  
  public $transferredBytes;
  protected $undeclaredQueryParametersType = QueryParameter::class;
  protected $undeclaredQueryParametersDataType = 'array';
  protected $vectorSearchStatisticsType = VectorSearchStatistics::class;
  protected $vectorSearchStatisticsDataType = '';

  
  public function setBiEngineStatistics(BiEngineStatistics $biEngineStatistics)
  {
    $this->biEngineStatistics = $biEngineStatistics;
  }
  
  public function getBiEngineStatistics()
  {
    return $this->biEngineStatistics;
  }
  
  public function setBillingTier($billingTier)
  {
    $this->billingTier = $billingTier;
  }
  
  public function getBillingTier()
  {
    return $this->billingTier;
  }
  
  public function setCacheHit($cacheHit)
  {
    $this->cacheHit = $cacheHit;
  }
  
  public function getCacheHit()
  {
    return $this->cacheHit;
  }
  
  public function setDclTargetDataset(DatasetReference $dclTargetDataset)
  {
    $this->dclTargetDataset = $dclTargetDataset;
  }
  
  public function getDclTargetDataset()
  {
    return $this->dclTargetDataset;
  }
  
  public function setDclTargetTable(TableReference $dclTargetTable)
  {
    $this->dclTargetTable = $dclTargetTable;
  }
  
  public function getDclTargetTable()
  {
    return $this->dclTargetTable;
  }
  
  public function setDclTargetView(TableReference $dclTargetView)
  {
    $this->dclTargetView = $dclTargetView;
  }
  
  public function getDclTargetView()
  {
    return $this->dclTargetView;
  }
  
  public function setDdlAffectedRowAccessPolicyCount($ddlAffectedRowAccessPolicyCount)
  {
    $this->ddlAffectedRowAccessPolicyCount = $ddlAffectedRowAccessPolicyCount;
  }
  
  public function getDdlAffectedRowAccessPolicyCount()
  {
    return $this->ddlAffectedRowAccessPolicyCount;
  }
  
  public function setDdlDestinationTable(TableReference $ddlDestinationTable)
  {
    $this->ddlDestinationTable = $ddlDestinationTable;
  }
  
  public function getDdlDestinationTable()
  {
    return $this->ddlDestinationTable;
  }
  
  public function setDdlOperationPerformed($ddlOperationPerformed)
  {
    $this->ddlOperationPerformed = $ddlOperationPerformed;
  }
  
  public function getDdlOperationPerformed()
  {
    return $this->ddlOperationPerformed;
  }
  
  public function setDdlTargetDataset(DatasetReference $ddlTargetDataset)
  {
    $this->ddlTargetDataset = $ddlTargetDataset;
  }
  
  public function getDdlTargetDataset()
  {
    return $this->ddlTargetDataset;
  }
  
  public function setDdlTargetRoutine(RoutineReference $ddlTargetRoutine)
  {
    $this->ddlTargetRoutine = $ddlTargetRoutine;
  }
  
  public function getDdlTargetRoutine()
  {
    return $this->ddlTargetRoutine;
  }
  
  public function setDdlTargetRowAccessPolicy(RowAccessPolicyReference $ddlTargetRowAccessPolicy)
  {
    $this->ddlTargetRowAccessPolicy = $ddlTargetRowAccessPolicy;
  }
  
  public function getDdlTargetRowAccessPolicy()
  {
    return $this->ddlTargetRowAccessPolicy;
  }
  
  public function setDdlTargetTable(TableReference $ddlTargetTable)
  {
    $this->ddlTargetTable = $ddlTargetTable;
  }
  
  public function getDdlTargetTable()
  {
    return $this->ddlTargetTable;
  }
  
  public function setDmlStats(DmlStatistics $dmlStats)
  {
    $this->dmlStats = $dmlStats;
  }
  
  public function getDmlStats()
  {
    return $this->dmlStats;
  }
  
  public function setEstimatedBytesProcessed($estimatedBytesProcessed)
  {
    $this->estimatedBytesProcessed = $estimatedBytesProcessed;
  }
  
  public function getEstimatedBytesProcessed()
  {
    return $this->estimatedBytesProcessed;
  }
  
  public function setExportDataStatistics(ExportDataStatistics $exportDataStatistics)
  {
    $this->exportDataStatistics = $exportDataStatistics;
  }
  
  public function getExportDataStatistics()
  {
    return $this->exportDataStatistics;
  }
  
  public function setExternalServiceCosts($externalServiceCosts)
  {
    $this->externalServiceCosts = $externalServiceCosts;
  }
  
  public function getExternalServiceCosts()
  {
    return $this->externalServiceCosts;
  }
  
  public function setIncrementalResultStats(IncrementalResultStats $incrementalResultStats)
  {
    $this->incrementalResultStats = $incrementalResultStats;
  }
  
  public function getIncrementalResultStats()
  {
    return $this->incrementalResultStats;
  }
  
  public function setLoadQueryStatistics(LoadQueryStatistics $loadQueryStatistics)
  {
    $this->loadQueryStatistics = $loadQueryStatistics;
  }
  
  public function getLoadQueryStatistics()
  {
    return $this->loadQueryStatistics;
  }
  
  public function setMaterializedViewStatistics(MaterializedViewStatistics $materializedViewStatistics)
  {
    $this->materializedViewStatistics = $materializedViewStatistics;
  }
  
  public function getMaterializedViewStatistics()
  {
    return $this->materializedViewStatistics;
  }
  
  public function setMetadataCacheStatistics(MetadataCacheStatistics $metadataCacheStatistics)
  {
    $this->metadataCacheStatistics = $metadataCacheStatistics;
  }
  
  public function getMetadataCacheStatistics()
  {
    return $this->metadataCacheStatistics;
  }
  
  public function setMlStatistics(MlStatistics $mlStatistics)
  {
    $this->mlStatistics = $mlStatistics;
  }
  
  public function getMlStatistics()
  {
    return $this->mlStatistics;
  }
  
  public function setModelTraining(BigQueryModelTraining $modelTraining)
  {
    $this->modelTraining = $modelTraining;
  }
  
  public function getModelTraining()
  {
    return $this->modelTraining;
  }
  
  public function setModelTrainingCurrentIteration($modelTrainingCurrentIteration)
  {
    $this->modelTrainingCurrentIteration = $modelTrainingCurrentIteration;
  }
  
  public function getModelTrainingCurrentIteration()
  {
    return $this->modelTrainingCurrentIteration;
  }
  
  public function setModelTrainingExpectedTotalIteration($modelTrainingExpectedTotalIteration)
  {
    $this->modelTrainingExpectedTotalIteration = $modelTrainingExpectedTotalIteration;
  }
  
  public function getModelTrainingExpectedTotalIteration()
  {
    return $this->modelTrainingExpectedTotalIteration;
  }
  
  public function setNumDmlAffectedRows($numDmlAffectedRows)
  {
    $this->numDmlAffectedRows = $numDmlAffectedRows;
  }
  
  public function getNumDmlAffectedRows()
  {
    return $this->numDmlAffectedRows;
  }
  
  public function setPerformanceInsights(PerformanceInsights $performanceInsights)
  {
    $this->performanceInsights = $performanceInsights;
  }
  
  public function getPerformanceInsights()
  {
    return $this->performanceInsights;
  }
  
  public function setQueryInfo(QueryInfo $queryInfo)
  {
    $this->queryInfo = $queryInfo;
  }
  
  public function getQueryInfo()
  {
    return $this->queryInfo;
  }
  
  public function setQueryPlan($queryPlan)
  {
    $this->queryPlan = $queryPlan;
  }
  
  public function getQueryPlan()
  {
    return $this->queryPlan;
  }
  
  public function setReferencedRoutines($referencedRoutines)
  {
    $this->referencedRoutines = $referencedRoutines;
  }
  
  public function getReferencedRoutines()
  {
    return $this->referencedRoutines;
  }
  
  public function setReferencedTables($referencedTables)
  {
    $this->referencedTables = $referencedTables;
  }
  
  public function getReferencedTables()
  {
    return $this->referencedTables;
  }
  
  public function setReservationUsage($reservationUsage)
  {
    $this->reservationUsage = $reservationUsage;
  }
  
  public function getReservationUsage()
  {
    return $this->reservationUsage;
  }
  
  public function setSchema(TableSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSearchStatistics(SearchStatistics $searchStatistics)
  {
    $this->searchStatistics = $searchStatistics;
  }
  
  public function getSearchStatistics()
  {
    return $this->searchStatistics;
  }
  
  public function setSparkStatistics(SparkStatistics $sparkStatistics)
  {
    $this->sparkStatistics = $sparkStatistics;
  }
  
  public function getSparkStatistics()
  {
    return $this->sparkStatistics;
  }
  
  public function setStatementType($statementType)
  {
    $this->statementType = $statementType;
  }
  
  public function getStatementType()
  {
    return $this->statementType;
  }
  
  public function setTimeline($timeline)
  {
    $this->timeline = $timeline;
  }
  
  public function getTimeline()
  {
    return $this->timeline;
  }
  
  public function setTotalBytesBilled($totalBytesBilled)
  {
    $this->totalBytesBilled = $totalBytesBilled;
  }
  
  public function getTotalBytesBilled()
  {
    return $this->totalBytesBilled;
  }
  
  public function setTotalBytesProcessed($totalBytesProcessed)
  {
    $this->totalBytesProcessed = $totalBytesProcessed;
  }
  
  public function getTotalBytesProcessed()
  {
    return $this->totalBytesProcessed;
  }
  
  public function setTotalBytesProcessedAccuracy($totalBytesProcessedAccuracy)
  {
    $this->totalBytesProcessedAccuracy = $totalBytesProcessedAccuracy;
  }
  
  public function getTotalBytesProcessedAccuracy()
  {
    return $this->totalBytesProcessedAccuracy;
  }
  
  public function setTotalPartitionsProcessed($totalPartitionsProcessed)
  {
    $this->totalPartitionsProcessed = $totalPartitionsProcessed;
  }
  
  public function getTotalPartitionsProcessed()
  {
    return $this->totalPartitionsProcessed;
  }
  
  public function setTotalServicesSkuSlotMs($totalServicesSkuSlotMs)
  {
    $this->totalServicesSkuSlotMs = $totalServicesSkuSlotMs;
  }
  
  public function getTotalServicesSkuSlotMs()
  {
    return $this->totalServicesSkuSlotMs;
  }
  
  public function setTotalSlotMs($totalSlotMs)
  {
    $this->totalSlotMs = $totalSlotMs;
  }
  
  public function getTotalSlotMs()
  {
    return $this->totalSlotMs;
  }
  
  public function setTransferredBytes($transferredBytes)
  {
    $this->transferredBytes = $transferredBytes;
  }
  
  public function getTransferredBytes()
  {
    return $this->transferredBytes;
  }
  
  public function setUndeclaredQueryParameters($undeclaredQueryParameters)
  {
    $this->undeclaredQueryParameters = $undeclaredQueryParameters;
  }
  
  public function getUndeclaredQueryParameters()
  {
    return $this->undeclaredQueryParameters;
  }
  
  public function setVectorSearchStatistics(VectorSearchStatistics $vectorSearchStatistics)
  {
    $this->vectorSearchStatistics = $vectorSearchStatistics;
  }
  
  public function getVectorSearchStatistics()
  {
    return $this->vectorSearchStatistics;
  }
}


class_alias(JobStatistics2::class, 'Google_Service_Bigquery_JobStatistics2');
