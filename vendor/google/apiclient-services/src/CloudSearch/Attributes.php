<?php


namespace Google\Service\CloudSearch;

class Attributes extends \Google\Collection
{
  protected $collection_key = 'attribute';
  protected $attributeType = Attribute::class;
  protected $attributeDataType = 'array';

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
}


class_alias(Attributes::class, 'Google_Service_CloudSearch_Attributes');
