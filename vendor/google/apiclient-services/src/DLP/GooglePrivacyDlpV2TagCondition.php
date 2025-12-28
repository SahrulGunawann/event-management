<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TagCondition extends \Google\Model
{
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  protected $tagType = GooglePrivacyDlpV2TagValue::class;
  protected $tagDataType = '';

  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setTag(GooglePrivacyDlpV2TagValue $tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(GooglePrivacyDlpV2TagCondition::class, 'Google_Service_DLP_GooglePrivacyDlpV2TagCondition');
