<?php


namespace Google\Service\Sheets;

class UpdateDimensionGroupRequest extends \Google\Model
{
  protected $dimensionGroupType = DimensionGroup::class;
  protected $dimensionGroupDataType = '';
  
  public $fields;

  
  public function setDimensionGroup(DimensionGroup $dimensionGroup)
  {
    $this->dimensionGroup = $dimensionGroup;
  }
  
  public function getDimensionGroup()
  {
    return $this->dimensionGroup;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(UpdateDimensionGroupRequest::class, 'Google_Service_Sheets_UpdateDimensionGroupRequest');
