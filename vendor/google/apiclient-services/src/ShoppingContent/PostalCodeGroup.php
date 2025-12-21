<?php


namespace Google\Service\ShoppingContent;

class PostalCodeGroup extends \Google\Collection
{
  protected $collection_key = 'postalCodeRanges';
  
  public $country;
  
  public $name;
  protected $postalCodeRangesType = PostalCodeRange::class;
  protected $postalCodeRangesDataType = 'array';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPostalCodeRanges($postalCodeRanges)
  {
    $this->postalCodeRanges = $postalCodeRanges;
  }
  
  public function getPostalCodeRanges()
  {
    return $this->postalCodeRanges;
  }
}


class_alias(PostalCodeGroup::class, 'Google_Service_ShoppingContent_PostalCodeGroup');
