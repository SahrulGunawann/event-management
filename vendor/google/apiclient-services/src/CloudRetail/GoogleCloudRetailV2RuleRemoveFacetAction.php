<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleRemoveFacetAction extends \Google\Collection
{
  protected $collection_key = 'attributeNames';
  
  public $attributeNames;

  
  public function setAttributeNames($attributeNames)
  {
    $this->attributeNames = $attributeNames;
  }
  
  public function getAttributeNames()
  {
    return $this->attributeNames;
  }
}


class_alias(GoogleCloudRetailV2RuleRemoveFacetAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleRemoveFacetAction');
