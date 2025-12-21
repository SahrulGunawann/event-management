<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2NumericalStatsResult extends \Google\Collection
{
  protected $collection_key = 'quantileValues';
  protected $maxValueType = GooglePrivacyDlpV2Value::class;
  protected $maxValueDataType = '';
  protected $minValueType = GooglePrivacyDlpV2Value::class;
  protected $minValueDataType = '';
  protected $quantileValuesType = GooglePrivacyDlpV2Value::class;
  protected $quantileValuesDataType = 'array';

  
  public function setMaxValue(GooglePrivacyDlpV2Value $maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue(GooglePrivacyDlpV2Value $minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setQuantileValues($quantileValues)
  {
    $this->quantileValues = $quantileValues;
  }
  
  public function getQuantileValues()
  {
    return $this->quantileValues;
  }
}


class_alias(GooglePrivacyDlpV2NumericalStatsResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2NumericalStatsResult');
