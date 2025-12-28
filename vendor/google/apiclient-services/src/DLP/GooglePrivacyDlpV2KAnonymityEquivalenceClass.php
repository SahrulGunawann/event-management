<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KAnonymityEquivalenceClass extends \Google\Collection
{
  protected $collection_key = 'quasiIdsValues';
  
  public $equivalenceClassSize;
  protected $quasiIdsValuesType = GooglePrivacyDlpV2Value::class;
  protected $quasiIdsValuesDataType = 'array';

  
  public function setEquivalenceClassSize($equivalenceClassSize)
  {
    $this->equivalenceClassSize = $equivalenceClassSize;
  }
  
  public function getEquivalenceClassSize()
  {
    return $this->equivalenceClassSize;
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


class_alias(GooglePrivacyDlpV2KAnonymityEquivalenceClass::class, 'Google_Service_DLP_GooglePrivacyDlpV2KAnonymityEquivalenceClass');
