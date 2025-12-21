<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Row extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GooglePrivacyDlpV2Value::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GooglePrivacyDlpV2Row::class, 'Google_Service_DLP_GooglePrivacyDlpV2Row');
