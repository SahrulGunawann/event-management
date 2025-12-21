<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummary extends \Google\Collection
{
  protected $collection_key = 'groupFindings';
  protected $allAssetsStatsType = ReportSummaryAssetAggregateStats::class;
  protected $allAssetsStatsDataType = '';
  protected $groupFindingsType = ReportSummaryGroupFinding::class;
  protected $groupFindingsDataType = 'array';

  
  public function setAllAssetsStats(ReportSummaryAssetAggregateStats $allAssetsStats)
  {
    $this->allAssetsStats = $allAssetsStats;
  }
  
  public function getAllAssetsStats()
  {
    return $this->allAssetsStats;
  }
  
  public function setGroupFindings($groupFindings)
  {
    $this->groupFindings = $groupFindings;
  }
  
  public function getGroupFindings()
  {
    return $this->groupFindings;
  }
}


class_alias(ReportSummary::class, 'Google_Service_MigrationCenterAPI_ReportSummary');
