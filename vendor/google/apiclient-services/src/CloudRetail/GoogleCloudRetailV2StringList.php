<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2StringList extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudRetailV2StringList::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2StringList');
