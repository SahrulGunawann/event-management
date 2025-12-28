<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Bucket extends \Google\Model
{
  protected $maxType = GooglePrivacyDlpV2Value::class;
  protected $maxDataType = '';
  protected $minType = GooglePrivacyDlpV2Value::class;
  protected $minDataType = '';
  protected $replacementValueType = GooglePrivacyDlpV2Value::class;
  protected $replacementValueDataType = '';

  
  public function setMax(GooglePrivacyDlpV2Value $max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin(GooglePrivacyDlpV2Value $min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
  
  public function setReplacementValue(GooglePrivacyDlpV2Value $replacementValue)
  {
    $this->replacementValue = $replacementValue;
  }
  
  public function getReplacementValue()
  {
    return $this->replacementValue;
  }
}


class_alias(GooglePrivacyDlpV2Bucket::class, 'Google_Service_DLP_GooglePrivacyDlpV2Bucket');
