<?php


namespace Google\Service\Docs;

class ListProperties extends \Google\Collection
{
  protected $collection_key = 'nestingLevels';
  protected $nestingLevelsType = NestingLevel::class;
  protected $nestingLevelsDataType = 'array';

  
  public function setNestingLevels($nestingLevels)
  {
    $this->nestingLevels = $nestingLevels;
  }
  
  public function getNestingLevels()
  {
    return $this->nestingLevels;
  }
}


class_alias(ListProperties::class, 'Google_Service_Docs_ListProperties');
