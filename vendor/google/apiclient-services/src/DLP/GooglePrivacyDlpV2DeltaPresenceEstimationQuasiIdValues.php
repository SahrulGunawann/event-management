<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeltaPresenceEstimationQuasiIdValues extends \Google\Collection
{
  protected $collection_key = 'quasiIdsValues';
  
  public $estimatedProbability;
  protected $quasiIdsValuesType = GooglePrivacyDlpV2Value::class;
  protected $quasiIdsValuesDataType = 'array';

  public function setEstimatedProbability($estimatedProbability)
  {
    $this->estimatedProbability = $estimatedProbability;
  }
  public function getEstimatedProbability()
  {
    return $this->estimatedProbability;
  }
  
  public function setQuasiIdsValues($quasiIdsValues)
  {
    $this->quasiIdsValues = $quasiIdsValues;
  }
  
  public function getQuasiIdsValues()
  {
    return $this->quasiIdsValues;
  }
}


class_alias(GooglePrivacyDlpV2DeltaPresenceEstimationQuasiIdValues::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeltaPresenceEstimationQuasiIdValues');
