<?php


namespace Google\Service\Sheets;

class AddDimensionGroupResponse extends \Google\Collection
{
  protected $collection_key = 'dimensionGroups';
  protected $dimensionGroupsType = DimensionGroup::class;
  protected $dimensionGroupsDataType = 'array';

  
  public function setDimensionGroups($dimensionGroups)
  {
    $this->dimensionGroups = $dimensionGroups;
  }
  
  public function getDimensionGroups()
  {
    return $this->dimensionGroups;
  }
}


class_alias(AddDimensionGroupResponse::class, 'Google_Service_Sheets_AddDimensionGroupResponse');
