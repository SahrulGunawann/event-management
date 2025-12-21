<?php


namespace Google\Service\CloudSearch;

class IntegerFacetingOptions extends \Google\Collection
{
  protected $collection_key = 'integerBuckets';
  
  public $integerBuckets;

  
  public function setIntegerBuckets($integerBuckets)
  {
    $this->integerBuckets = $integerBuckets;
  }
  
  public function getIntegerBuckets()
  {
    return $this->integerBuckets;
  }
}


class_alias(IntegerFacetingOptions::class, 'Google_Service_CloudSearch_IntegerFacetingOptions');
