<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleRestriction extends \Google\Model
{
  
  public $floor;
  protected $floorType = RepricingRuleRestrictionBoundary::class;
  protected $floorDataType = '';
  
  public $useAutoPricingMinPrice;

  
  public function setFloor(RepricingRuleRestrictionBoundary $floor)
  {
    $this->floor = $floor;
  }
  
  public function getFloor()
  {
    return $this->floor;
  }
  
  public function setUseAutoPricingMinPrice($useAutoPricingMinPrice)
  {
    $this->useAutoPricingMinPrice = $useAutoPricingMinPrice;
  }
  
  public function getUseAutoPricingMinPrice()
  {
    return $this->useAutoPricingMinPrice;
  }
}


class_alias(RepricingRuleRestriction::class, 'Google_Service_ShoppingContent_RepricingRuleRestriction');
