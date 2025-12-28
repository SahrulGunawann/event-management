<?php


namespace Google\Service\AdMob;

class StringList extends \Google\Collection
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


class_alias(StringList::class, 'Google_Service_AdMob_StringList');
