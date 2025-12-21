<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AnalyzeDataSourceRiskDetails extends \Google\Model
{
  protected $categoricalStatsResultType = GooglePrivacyDlpV2CategoricalStatsResult::class;
  protected $categoricalStatsResultDataType = '';
  protected $deltaPresenceEstimationResultType = GooglePrivacyDlpV2DeltaPresenceEstimationResult::class;
  protected $deltaPresenceEstimationResultDataType = '';
  protected $kAnonymityResultType = GooglePrivacyDlpV2KAnonymityResult::class;
  protected $kAnonymityResultDataType = '';
  protected $kMapEstimationResultType = GooglePrivacyDlpV2KMapEstimationResult::class;
  protected $kMapEstimationResultDataType = '';
  protected $lDiversityResultType = GooglePrivacyDlpV2LDiversityResult::class;
  protected $lDiversityResultDataType = '';
  protected $numericalStatsResultType = GooglePrivacyDlpV2NumericalStatsResult::class;
  protected $numericalStatsResultDataType = '';
  protected $requestedOptionsType = GooglePrivacyDlpV2RequestedRiskAnalysisOptions::class;
  protected $requestedOptionsDataType = '';
  protected $requestedPrivacyMetricType = GooglePrivacyDlpV2PrivacyMetric::class;
  protected $requestedPrivacyMetricDataType = '';
  protected $requestedSourceTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $requestedSourceTableDataType = '';

  
  public function setCategoricalStatsResult(GooglePrivacyDlpV2CategoricalStatsResult $categoricalStatsResult)
  {
    $this->categoricalStatsResult = $categoricalStatsResult;
  }
  
  public function getCategoricalStatsResult()
  {
    return $this->categoricalStatsResult;
  }
  
  public function setDeltaPresenceEstimationResult(GooglePrivacyDlpV2DeltaPresenceEstimationResult $deltaPresenceEstimationResult)
  {
    $this->deltaPresenceEstimationResult = $deltaPresenceEstimationResult;
  }
  
  public function getDeltaPresenceEstimationResult()
  {
    return $this->deltaPresenceEstimationResult;
  }
  
  public function setKAnonymityResult(GooglePrivacyDlpV2KAnonymityResult $kAnonymityResult)
  {
    $this->kAnonymityResult = $kAnonymityResult;
  }
  
  public function getKAnonymityResult()
  {
    return $this->kAnonymityResult;
  }
  
  public function setKMapEstimationResult(GooglePrivacyDlpV2KMapEstimationResult $kMapEstimationResult)
  {
    $this->kMapEstimationResult = $kMapEstimationResult;
  }
  
  public function getKMapEstimationResult()
  {
    return $this->kMapEstimationResult;
  }
  
  public function setLDiversityResult(GooglePrivacyDlpV2LDiversityResult $lDiversityResult)
  {
    $this->lDiversityResult = $lDiversityResult;
  }
  
  public function getLDiversityResult()
  {
    return $this->lDiversityResult;
  }
  
  public function setNumericalStatsResult(GooglePrivacyDlpV2NumericalStatsResult $numericalStatsResult)
  {
    $this->numericalStatsResult = $numericalStatsResult;
  }
  
  public function getNumericalStatsResult()
  {
    return $this->numericalStatsResult;
  }
  
  public function setRequestedOptions(GooglePrivacyDlpV2RequestedRiskAnalysisOptions $requestedOptions)
  {
    $this->requestedOptions = $requestedOptions;
  }
  
  public function getRequestedOptions()
  {
    return $this->requestedOptions;
  }
  
  public function setRequestedPrivacyMetric(GooglePrivacyDlpV2PrivacyMetric $requestedPrivacyMetric)
  {
    $this->requestedPrivacyMetric = $requestedPrivacyMetric;
  }
  
  public function getRequestedPrivacyMetric()
  {
    return $this->requestedPrivacyMetric;
  }
  
  public function setRequestedSourceTable(GooglePrivacyDlpV2BigQueryTable $requestedSourceTable)
  {
    $this->requestedSourceTable = $requestedSourceTable;
  }
  
  public function getRequestedSourceTable()
  {
    return $this->requestedSourceTable;
  }
}


class_alias(GooglePrivacyDlpV2AnalyzeDataSourceRiskDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2AnalyzeDataSourceRiskDetails');
