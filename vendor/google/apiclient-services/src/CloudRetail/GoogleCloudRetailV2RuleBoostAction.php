<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleBoostAction extends \Google\Model
{
  
  public $boost;
  
  public $productsFilter;

  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
  }
  
  public function setProductsFilter($productsFilter)
  {
    $this->productsFilter = $productsFilter;
  }
  
  public function getProductsFilter()
  {
    return $this->productsFilter;
  }
}


class_alias(GoogleCloudRetailV2RuleBoostAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleBoostAction');
