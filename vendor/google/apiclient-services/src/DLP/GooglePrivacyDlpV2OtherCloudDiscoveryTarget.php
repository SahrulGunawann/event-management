<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherCloudDiscoveryTarget extends \Google\Model
{
  protected $conditionsType = GooglePrivacyDlpV2DiscoveryOtherCloudConditions::class;
  protected $conditionsDataType = '';
  protected $dataSourceTypeType = GooglePrivacyDlpV2DataSourceType::class;
  protected $dataSourceTypeDataType = '';
  protected $disabledType = GooglePrivacyDlpV2Disabled::class;
  protected $disabledDataType = '';
  protected $filterType = GooglePrivacyDlpV2DiscoveryOtherCloudFilter::class;
  protected $filterDataType = '';
  protected $generationCadenceType = GooglePrivacyDlpV2DiscoveryOtherCloudGenerationCadence::class;
  protected $generationCadenceDataType = '';

  
  public function setConditions(GooglePrivacyDlpV2DiscoveryOtherCloudConditions $conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDataSourceType(GooglePrivacyDlpV2DataSourceType $dataSourceType)
  {
    $this->dataSourceType = $dataSourceType;
  }
  
  public function getDataSourceType()
  {
    return $this->dataSourceType;
  }
  
  public function setDisabled(GooglePrivacyDlpV2Disabled $disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setFilter(GooglePrivacyDlpV2DiscoveryOtherCloudFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGenerationCadence(GooglePrivacyDlpV2DiscoveryOtherCloudGenerationCadence $generationCadence)
  {
    $this->generationCadence = $generationCadence;
  }
  
  public function getGenerationCadence()
  {
    return $this->generationCadence;
  }
}


class_alias(GooglePrivacyDlpV2OtherCloudDiscoveryTarget::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherCloudDiscoveryTarget');
