<?php


namespace Google\Service\ShoppingContent;

class ProductViewItemIssueItemIssueType extends \Google\Model
{
  
  public $canonicalAttribute;
  
  public $code;

  
  public function setCanonicalAttribute($canonicalAttribute)
  {
    $this->canonicalAttribute = $canonicalAttribute;
  }
  
  public function getCanonicalAttribute()
  {
    return $this->canonicalAttribute;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(ProductViewItemIssueItemIssueType::class, 'Google_Service_ShoppingContent_ProductViewItemIssueItemIssueType');
