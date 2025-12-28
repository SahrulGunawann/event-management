<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudSqlDiscoveryTarget extends \Google\Model
{
  protected $conditionsType = GooglePrivacyDlpV2DiscoveryCloudSqlConditions::class;
  protected $conditionsDataType = '';
  protected $disabledType = GooglePrivacyDlpV2Disabled::class;
  protected $disabledDataType = '';
  protected $filterType = GooglePrivacyDlpV2DiscoveryCloudSqlFilter::class;
  protected $filterDataType = '';
  protected $generationCadenceType = GooglePrivacyDlpV2DiscoveryCloudSqlGenerationCadence::class;
  protected $generationCadenceDataType = '';

  
  public function setConditions(GooglePrivacyDlpV2DiscoveryCloudSqlConditions $conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDisabled(GooglePrivacyDlpV2Disabled $disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setFilter(GooglePrivacyDlpV2DiscoveryCloudSqlFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGenerationCadence(GooglePrivacyDlpV2DiscoveryCloudSqlGenerationCadence $generationCadence)
  {
    $this->generationCadence = $generationCadence;
  }
  
  public function getGenerationCadence()
  {
    return $this->generationCadence;
  }
}


class_alias(GooglePrivacyDlpV2CloudSqlDiscoveryTarget::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudSqlDiscoveryTarget');
