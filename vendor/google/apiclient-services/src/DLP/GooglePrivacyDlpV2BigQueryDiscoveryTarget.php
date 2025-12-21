<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryDiscoveryTarget extends \Google\Model
{
  protected $cadenceType = GooglePrivacyDlpV2DiscoveryGenerationCadence::class;
  protected $cadenceDataType = '';
  protected $conditionsType = GooglePrivacyDlpV2DiscoveryBigQueryConditions::class;
  protected $conditionsDataType = '';
  protected $disabledType = GooglePrivacyDlpV2Disabled::class;
  protected $disabledDataType = '';
  protected $filterType = GooglePrivacyDlpV2DiscoveryBigQueryFilter::class;
  protected $filterDataType = '';

  
  public function setCadence(GooglePrivacyDlpV2DiscoveryGenerationCadence $cadence)
  {
    $this->cadence = $cadence;
  }
  
  public function getCadence()
  {
    return $this->cadence;
  }
  
  public function setConditions(GooglePrivacyDlpV2DiscoveryBigQueryConditions $conditions)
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
  
  public function setFilter(GooglePrivacyDlpV2DiscoveryBigQueryFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(GooglePrivacyDlpV2BigQueryDiscoveryTarget::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryDiscoveryTarget');
