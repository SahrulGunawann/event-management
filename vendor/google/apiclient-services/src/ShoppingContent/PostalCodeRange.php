<?php


namespace Google\Service\ShoppingContent;

class PostalCodeRange extends \Google\Model
{
  
  public $postalCodeRangeBegin;
  
  public $postalCodeRangeEnd;

  
  public function setPostalCodeRangeBegin($postalCodeRangeBegin)
  {
    $this->postalCodeRangeBegin = $postalCodeRangeBegin;
  }
  
  public function getPostalCodeRangeBegin()
  {
    return $this->postalCodeRangeBegin;
  }
  
  public function setPostalCodeRangeEnd($postalCodeRangeEnd)
  {
    $this->postalCodeRangeEnd = $postalCodeRangeEnd;
  }
  
  public function getPostalCodeRangeEnd()
  {
    return $this->postalCodeRangeEnd;
  }
}


class_alias(PostalCodeRange::class, 'Google_Service_ShoppingContent_PostalCodeRange');
