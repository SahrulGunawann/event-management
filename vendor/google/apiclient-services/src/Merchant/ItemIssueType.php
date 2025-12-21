<?php


namespace Google\Service\Merchant;

class ItemIssueType extends \Google\Model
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


class_alias(ItemIssueType::class, 'Google_Service_Merchant_ItemIssueType');
