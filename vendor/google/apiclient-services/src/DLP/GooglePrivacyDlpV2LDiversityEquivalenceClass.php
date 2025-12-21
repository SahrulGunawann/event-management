<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LDiversityEquivalenceClass extends \Google\Collection
{
  protected $collection_key = 'topSensitiveValues';
  
  public $equivalenceClassSize;
  
  public $numDistinctSensitiveValues;
  protected $quasiIdsValuesType = GooglePrivacyDlpV2Value::class;
  protected $quasiIdsValuesDataType = 'array';
  protected $topSensitiveValuesType = GooglePrivacyDlpV2ValueFrequency::class;
  protected $topSensitiveValuesDataType = 'array';

  
  public function setEquivalenceClassSize($equivalenceClassSize)
  {
    $this->equivalenceClassSize = $equivalenceClassSize;
  }
  
  public function getEquivalenceClassSize()
  {
    return $this->equivalenceClassSize;
  }
  
  public function setNumDistinctSensitiveValues($numDistinctSensitiveValues)
  {
    $this->numDistinctSensitiveValues = $numDistinctSensitiveValues;
  }
  
  public function getNumDistinctSensitiveValues()
  {
    return $this->numDistinctSensitiveValues;
  }
  
  public function setQuasiIdsValues($quasiIdsValues)
  {
    $this->quasiIdsValues = $quasiIdsValues;
  }
  
  public function getQuasiIdsValues()
  {
    return $this->quasiIdsValues;
  }
  
  public function setTopSensitiveValues($topSensitiveValues)
  {
    $this->topSensitiveValues = $topSensitiveValues;
  }
  
  public function getTopSensitiveValues()
  {
    return $this->topSensitiveValues;
  }
}


class_alias(GooglePrivacyDlpV2LDiversityEquivalenceClass::class, 'Google_Service_DLP_GooglePrivacyDlpV2LDiversityEquivalenceClass');
