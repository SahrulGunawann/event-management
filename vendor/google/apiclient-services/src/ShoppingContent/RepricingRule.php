<?php


namespace Google\Service\ShoppingContent;

class RepricingRule extends \Google\Model
{
  
  public $cogsBasedRule;
  protected $cogsBasedRuleType = RepricingRuleCostOfGoodsSaleRule::class;
  protected $cogsBasedRuleDataType = '';
  
  public $countryCode;
  
  public $effectiveTimePeriod;
  protected $effectiveTimePeriodType = RepricingRuleEffectiveTime::class;
  protected $effectiveTimePeriodDataType = '';
  
  public $eligibleOfferMatcher;
  protected $eligibleOfferMatcherType = RepricingRuleEligibleOfferMatcher::class;
  protected $eligibleOfferMatcherDataType = '';
  
  public $languageCode;
  
  public $merchantId;
  
  public $paused;
  
  public $restriction;
  protected $restrictionType = RepricingRuleRestriction::class;
  protected $restrictionDataType = '';
  
  public $ruleId;
  
  public $statsBasedRule;
  protected $statsBasedRuleType = RepricingRuleStatsBasedRule::class;
  protected $statsBasedRuleDataType = '';
  
  public $title;
  
  public $type;

  
  public function setCogsBasedRule(RepricingRuleCostOfGoodsSaleRule $cogsBasedRule)
  {
    $this->cogsBasedRule = $cogsBasedRule;
  }
  
  public function getCogsBasedRule()
  {
    return $this->cogsBasedRule;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setEffectiveTimePeriod(RepricingRuleEffectiveTime $effectiveTimePeriod)
  {
    $this->effectiveTimePeriod = $effectiveTimePeriod;
  }
  
  public function getEffectiveTimePeriod()
  {
    return $this->effectiveTimePeriod;
  }
  
  public function setEligibleOfferMatcher(RepricingRuleEligibleOfferMatcher $eligibleOfferMatcher)
  {
    $this->eligibleOfferMatcher = $eligibleOfferMatcher;
  }
  
  public function getEligibleOfferMatcher()
  {
    return $this->eligibleOfferMatcher;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setPaused($paused)
  {
    $this->paused = $paused;
  }
  
  public function getPaused()
  {
    return $this->paused;
  }
  
  public function setRestriction(RepricingRuleRestriction $restriction)
  {
    $this->restriction = $restriction;
  }
  
  public function getRestriction()
  {
    return $this->restriction;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setStatsBasedRule(RepricingRuleStatsBasedRule $statsBasedRule)
  {
    $this->statsBasedRule = $statsBasedRule;
  }
  
  public function getStatsBasedRule()
  {
    return $this->statsBasedRule;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RepricingRule::class, 'Google_Service_ShoppingContent_RepricingRule');
