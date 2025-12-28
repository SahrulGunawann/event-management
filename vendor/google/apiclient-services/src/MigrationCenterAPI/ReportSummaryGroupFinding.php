<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryGroupFinding extends \Google\Collection
{
  protected $collection_key = 'preferenceSetFindings';
  protected $assetAggregateStatsType = ReportSummaryAssetAggregateStats::class;
  protected $assetAggregateStatsDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $overlappingAssetCount;
  protected $preferenceSetFindingsType = ReportSummaryGroupPreferenceSetFinding::class;
  protected $preferenceSetFindingsDataType = 'array';

  
  public function setAssetAggregateStats(ReportSummaryAssetAggregateStats $assetAggregateStats)
  {
    $this->assetAggregateStats = $assetAggregateStats;
  }
  
  public function getAssetAggregateStats()
  {
    return $this->assetAggregateStats;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setOverlappingAssetCount($overlappingAssetCount)
  {
    $this->overlappingAssetCount = $overlappingAssetCount;
  }
  
  public function getOverlappingAssetCount()
  {
    return $this->overlappingAssetCount;
  }
  
  public function setPreferenceSetFindings($preferenceSetFindings)
  {
    $this->preferenceSetFindings = $preferenceSetFindings;
  }
  
  public function getPreferenceSetFindings()
  {
    return $this->preferenceSetFindings;
  }
}


class_alias(ReportSummaryGroupFinding::class, 'Google_Service_MigrationCenterAPI_ReportSummaryGroupFinding');
