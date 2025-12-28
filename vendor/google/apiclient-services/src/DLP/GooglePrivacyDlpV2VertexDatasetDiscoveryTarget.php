<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VertexDatasetDiscoveryTarget extends \Google\Model
{
  protected $conditionsType = GooglePrivacyDlpV2DiscoveryVertexDatasetConditions::class;
  protected $conditionsDataType = '';
  protected $disabledType = GooglePrivacyDlpV2Disabled::class;
  protected $disabledDataType = '';
  protected $filterType = GooglePrivacyDlpV2DiscoveryVertexDatasetFilter::class;
  protected $filterDataType = '';
  protected $generationCadenceType = GooglePrivacyDlpV2DiscoveryVertexDatasetGenerationCadence::class;
  protected $generationCadenceDataType = '';

  
  public function setConditions(GooglePrivacyDlpV2DiscoveryVertexDatasetConditions $conditions)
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
  
  public function setFilter(GooglePrivacyDlpV2DiscoveryVertexDatasetFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGenerationCadence(GooglePrivacyDlpV2DiscoveryVertexDatasetGenerationCadence $generationCadence)
  {
    $this->generationCadence = $generationCadence;
  }
  
  public function getGenerationCadence()
  {
    return $this->generationCadence;
  }
}


class_alias(GooglePrivacyDlpV2VertexDatasetDiscoveryTarget::class, 'Google_Service_DLP_GooglePrivacyDlpV2VertexDatasetDiscoveryTarget');
