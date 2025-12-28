<?php


namespace Google\Service\Dfareporting;

class DynamicProfileFeedSettings extends \Google\Model
{
  
  public $dynamicFeedId;
  protected $dynamicRulesType = DynamicRules::class;
  protected $dynamicRulesDataType = '';
  
  public $quantity;

  
  public function setDynamicFeedId($dynamicFeedId)
  {
    $this->dynamicFeedId = $dynamicFeedId;
  }
  
  public function getDynamicFeedId()
  {
    return $this->dynamicFeedId;
  }
  
  public function setDynamicRules(DynamicRules $dynamicRules)
  {
    $this->dynamicRules = $dynamicRules;
  }
  
  public function getDynamicRules()
  {
    return $this->dynamicRules;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
}


class_alias(DynamicProfileFeedSettings::class, 'Google_Service_Dfareporting_DynamicProfileFeedSettings');
