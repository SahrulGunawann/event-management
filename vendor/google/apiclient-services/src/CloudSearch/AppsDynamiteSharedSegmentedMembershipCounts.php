<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSegmentedMembershipCounts extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $valueType = AppsDynamiteSharedSegmentedMembershipCount::class;
  protected $valueDataType = 'array';

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AppsDynamiteSharedSegmentedMembershipCounts::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSegmentedMembershipCounts');
