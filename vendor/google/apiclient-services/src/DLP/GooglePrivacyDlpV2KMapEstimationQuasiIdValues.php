<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KMapEstimationQuasiIdValues extends \Google\Collection
{
  protected $collection_key = 'quasiIdsValues';
  
  public $estimatedAnonymity;
  protected $quasiIdsValuesType = GooglePrivacyDlpV2Value::class;
  protected $quasiIdsValuesDataType = 'array';

  
  public function setEstimatedAnonymity($estimatedAnonymity)
  {
    $this->estimatedAnonymity = $estimatedAnonymity;
  }
  
  public function getEstimatedAnonymity()
  {
    return $this->estimatedAnonymity;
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


class_alias(GooglePrivacyDlpV2KMapEstimationQuasiIdValues::class, 'Google_Service_DLP_GooglePrivacyDlpV2KMapEstimationQuasiIdValues');
