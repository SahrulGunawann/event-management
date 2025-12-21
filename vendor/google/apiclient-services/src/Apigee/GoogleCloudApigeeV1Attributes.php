<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Attributes extends \Google\Collection
{
  protected $collection_key = 'attribute';
  protected $attributeType = GoogleCloudApigeeV1Attribute::class;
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


class_alias(GoogleCloudApigeeV1Attributes::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Attributes');
