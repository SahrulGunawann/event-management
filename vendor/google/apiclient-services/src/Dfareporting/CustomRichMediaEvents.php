<?php


namespace Google\Service\Dfareporting;

class CustomRichMediaEvents extends \Google\Collection
{
  protected $collection_key = 'filteredEventIds';
  protected $filteredEventIdsType = DimensionValue::class;
  protected $filteredEventIdsDataType = 'array';
  
  public $kind;

  
  public function setFilteredEventIds($filteredEventIds)
  {
    $this->filteredEventIds = $filteredEventIds;
  }
  
  public function getFilteredEventIds()
  {
    return $this->filteredEventIds;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(CustomRichMediaEvents::class, 'Google_Service_Dfareporting_CustomRichMediaEvents');
