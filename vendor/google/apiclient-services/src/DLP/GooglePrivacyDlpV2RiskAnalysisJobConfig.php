<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RiskAnalysisJobConfig extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = GooglePrivacyDlpV2Action::class;
  protected $actionsDataType = 'array';
  protected $privacyMetricType = GooglePrivacyDlpV2PrivacyMetric::class;
  protected $privacyMetricDataType = '';
  protected $sourceTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $sourceTableDataType = '';

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setPrivacyMetric(GooglePrivacyDlpV2PrivacyMetric $privacyMetric)
  {
    $this->privacyMetric = $privacyMetric;
  }
  
  public function getPrivacyMetric()
  {
    return $this->privacyMetric;
  }
  
  public function setSourceTable(GooglePrivacyDlpV2BigQueryTable $sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
}


class_alias(GooglePrivacyDlpV2RiskAnalysisJobConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2RiskAnalysisJobConfig');
