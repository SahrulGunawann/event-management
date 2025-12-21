<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TagResources extends \Google\Collection
{
  protected $collection_key = 'tagConditions';
  
  public $lowerDataRiskToLow;
  
  public $profileGenerationsToTag;
  protected $tagConditionsType = GooglePrivacyDlpV2TagCondition::class;
  protected $tagConditionsDataType = 'array';

  
  public function setLowerDataRiskToLow($lowerDataRiskToLow)
  {
    $this->lowerDataRiskToLow = $lowerDataRiskToLow;
  }
  
  public function getLowerDataRiskToLow()
  {
    return $this->lowerDataRiskToLow;
  }
  
  public function setProfileGenerationsToTag($profileGenerationsToTag)
  {
    $this->profileGenerationsToTag = $profileGenerationsToTag;
  }
  
  public function getProfileGenerationsToTag()
  {
    return $this->profileGenerationsToTag;
  }
  
  public function setTagConditions($tagConditions)
  {
    $this->tagConditions = $tagConditions;
  }
  
  public function getTagConditions()
  {
    return $this->tagConditions;
  }
}


class_alias(GooglePrivacyDlpV2TagResources::class, 'Google_Service_DLP_GooglePrivacyDlpV2TagResources');
