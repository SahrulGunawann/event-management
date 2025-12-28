<?php


namespace Google\Service\Dfareporting;

class ClickThroughUrlSuffixProperties extends \Google\Model
{
  
  public $clickThroughUrlSuffix;
  
  public $overrideInheritedSuffix;

  
  public function setClickThroughUrlSuffix($clickThroughUrlSuffix)
  {
    $this->clickThroughUrlSuffix = $clickThroughUrlSuffix;
  }
  
  public function getClickThroughUrlSuffix()
  {
    return $this->clickThroughUrlSuffix;
  }
  
  public function setOverrideInheritedSuffix($overrideInheritedSuffix)
  {
    $this->overrideInheritedSuffix = $overrideInheritedSuffix;
  }
  
  public function getOverrideInheritedSuffix()
  {
    return $this->overrideInheritedSuffix;
  }
}


class_alias(ClickThroughUrlSuffixProperties::class, 'Google_Service_Dfareporting_ClickThroughUrlSuffixProperties');
