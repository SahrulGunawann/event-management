<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonKeyword extends \Google\Model
{
  
  public $adGroupCriterion;
  protected $infoType = GoogleAdsSearchads360V0CommonKeywordInfo::class;
  protected $infoDataType = '';

  
  public function setAdGroupCriterion($adGroupCriterion)
  {
    $this->adGroupCriterion = $adGroupCriterion;
  }
  
  public function getAdGroupCriterion()
  {
    return $this->adGroupCriterion;
  }
  
  public function setInfo(GoogleAdsSearchads360V0CommonKeywordInfo $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
}


class_alias(GoogleAdsSearchads360V0CommonKeyword::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonKeyword');
