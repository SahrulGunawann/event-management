<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleEligibleOfferMatcherStringMatcher extends \Google\Collection
{
  protected $collection_key = 'strAttributes';
  
  public $strAttributes;

  
  public function setStrAttributes($strAttributes)
  {
    $this->strAttributes = $strAttributes;
  }
  
  public function getStrAttributes()
  {
    return $this->strAttributes;
  }
}


class_alias(RepricingRuleEligibleOfferMatcherStringMatcher::class, 'Google_Service_ShoppingContent_RepricingRuleEligibleOfferMatcherStringMatcher');
