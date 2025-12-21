<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleEligibleOfferMatcher extends \Google\Model
{
  
  public $brandMatcher;
  protected $brandMatcherType = RepricingRuleEligibleOfferMatcherStringMatcher::class;
  protected $brandMatcherDataType = '';
  
  public $itemGroupIdMatcher;
  protected $itemGroupIdMatcherType = RepricingRuleEligibleOfferMatcherStringMatcher::class;
  protected $itemGroupIdMatcherDataType = '';
  
  public $matcherOption;
  
  public $offerIdMatcher;
  protected $offerIdMatcherType = RepricingRuleEligibleOfferMatcherStringMatcher::class;
  protected $offerIdMatcherDataType = '';
  
  public $skipWhenOnPromotion;

  
  public function setBrandMatcher(RepricingRuleEligibleOfferMatcherStringMatcher $brandMatcher)
  {
    $this->brandMatcher = $brandMatcher;
  }
  
  public function getBrandMatcher()
  {
    return $this->brandMatcher;
  }
  
  public function setItemGroupIdMatcher(RepricingRuleEligibleOfferMatcherStringMatcher $itemGroupIdMatcher)
  {
    $this->itemGroupIdMatcher = $itemGroupIdMatcher;
  }
  
  public function getItemGroupIdMatcher()
  {
    return $this->itemGroupIdMatcher;
  }
  
  public function setMatcherOption($matcherOption)
  {
    $this->matcherOption = $matcherOption;
  }
  
  public function getMatcherOption()
  {
    return $this->matcherOption;
  }
  
  public function setOfferIdMatcher(RepricingRuleEligibleOfferMatcherStringMatcher $offerIdMatcher)
  {
    $this->offerIdMatcher = $offerIdMatcher;
  }
  
  public function getOfferIdMatcher()
  {
    return $this->offerIdMatcher;
  }
  
  public function setSkipWhenOnPromotion($skipWhenOnPromotion)
  {
    $this->skipWhenOnPromotion = $skipWhenOnPromotion;
  }
  
  public function getSkipWhenOnPromotion()
  {
    return $this->skipWhenOnPromotion;
  }
}


class_alias(RepricingRuleEligibleOfferMatcher::class, 'Google_Service_ShoppingContent_RepricingRuleEligibleOfferMatcher');
