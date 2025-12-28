<?php


namespace Google\Service\Solar;

class SolarPotential extends \Google\Collection
{
  protected $collection_key = 'solarPanels';
  protected $buildingStatsType = SizeAndSunshineStats::class;
  protected $buildingStatsDataType = '';
  
  public $carbonOffsetFactorKgPerMwh;
  protected $financialAnalysesType = FinancialAnalysis::class;
  protected $financialAnalysesDataType = 'array';
  
  public $maxArrayAreaMeters2;
  
  public $maxArrayPanelsCount;
  
  public $maxSunshineHoursPerYear;
  
  public $panelCapacityWatts;
  
  public $panelHeightMeters;
  
  public $panelLifetimeYears;
  
  public $panelWidthMeters;
  protected $roofSegmentStatsType = RoofSegmentSizeAndSunshineStats::class;
  protected $roofSegmentStatsDataType = 'array';
  protected $solarPanelConfigsType = SolarPanelConfig::class;
  protected $solarPanelConfigsDataType = 'array';
  protected $solarPanelsType = SolarPanel::class;
  protected $solarPanelsDataType = 'array';
  protected $wholeRoofStatsType = SizeAndSunshineStats::class;
  protected $wholeRoofStatsDataType = '';

  
  public function setBuildingStats(SizeAndSunshineStats $buildingStats)
  {
    $this->buildingStats = $buildingStats;
  }
  
  public function getBuildingStats()
  {
    return $this->buildingStats;
  }
  
  public function setCarbonOffsetFactorKgPerMwh($carbonOffsetFactorKgPerMwh)
  {
    $this->carbonOffsetFactorKgPerMwh = $carbonOffsetFactorKgPerMwh;
  }
  
  public function getCarbonOffsetFactorKgPerMwh()
  {
    return $this->carbonOffsetFactorKgPerMwh;
  }
  
  public function setFinancialAnalyses($financialAnalyses)
  {
    $this->financialAnalyses = $financialAnalyses;
  }
  
  public function getFinancialAnalyses()
  {
    return $this->financialAnalyses;
  }
  
  public function setMaxArrayAreaMeters2($maxArrayAreaMeters2)
  {
    $this->maxArrayAreaMeters2 = $maxArrayAreaMeters2;
  }
  
  public function getMaxArrayAreaMeters2()
  {
    return $this->maxArrayAreaMeters2;
  }
  
  public function setMaxArrayPanelsCount($maxArrayPanelsCount)
  {
    $this->maxArrayPanelsCount = $maxArrayPanelsCount;
  }
  
  public function getMaxArrayPanelsCount()
  {
    return $this->maxArrayPanelsCount;
  }
  
  public function setMaxSunshineHoursPerYear($maxSunshineHoursPerYear)
  {
    $this->maxSunshineHoursPerYear = $maxSunshineHoursPerYear;
  }
  
  public function getMaxSunshineHoursPerYear()
  {
    return $this->maxSunshineHoursPerYear;
  }
  
  public function setPanelCapacityWatts($panelCapacityWatts)
  {
    $this->panelCapacityWatts = $panelCapacityWatts;
  }
  
  public function getPanelCapacityWatts()
  {
    return $this->panelCapacityWatts;
  }
  
  public function setPanelHeightMeters($panelHeightMeters)
  {
    $this->panelHeightMeters = $panelHeightMeters;
  }
  
  public function getPanelHeightMeters()
  {
    return $this->panelHeightMeters;
  }
  
  public function setPanelLifetimeYears($panelLifetimeYears)
  {
    $this->panelLifetimeYears = $panelLifetimeYears;
  }
  
  public function getPanelLifetimeYears()
  {
    return $this->panelLifetimeYears;
  }
  
  public function setPanelWidthMeters($panelWidthMeters)
  {
    $this->panelWidthMeters = $panelWidthMeters;
  }
  
  public function getPanelWidthMeters()
  {
    return $this->panelWidthMeters;
  }
  
  public function setRoofSegmentStats($roofSegmentStats)
  {
    $this->roofSegmentStats = $roofSegmentStats;
  }
  
  public function getRoofSegmentStats()
  {
    return $this->roofSegmentStats;
  }
  
  public function setSolarPanelConfigs($solarPanelConfigs)
  {
    $this->solarPanelConfigs = $solarPanelConfigs;
  }
  
  public function getSolarPanelConfigs()
  {
    return $this->solarPanelConfigs;
  }
  
  public function setSolarPanels($solarPanels)
  {
    $this->solarPanels = $solarPanels;
  }
  
  public function getSolarPanels()
  {
    return $this->solarPanels;
  }
  
  public function setWholeRoofStats(SizeAndSunshineStats $wholeRoofStats)
  {
    $this->wholeRoofStats = $wholeRoofStats;
  }
  
  public function getWholeRoofStats()
  {
    return $this->wholeRoofStats;
  }
}


class_alias(SolarPotential::class, 'Google_Service_Solar_SolarPotential');
