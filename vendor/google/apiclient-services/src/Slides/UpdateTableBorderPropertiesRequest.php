<?php


namespace Google\Service\Slides;

class UpdateTableBorderPropertiesRequest extends \Google\Model
{
  
  public const BORDER_POSITION_ALL = 'ALL';
  
  public const BORDER_POSITION_BOTTOM = 'BOTTOM';
  
  public const BORDER_POSITION_INNER = 'INNER';
  
  public const BORDER_POSITION_INNER_HORIZONTAL = 'INNER_HORIZONTAL';
  
  public const BORDER_POSITION_INNER_VERTICAL = 'INNER_VERTICAL';
  
  public const BORDER_POSITION_LEFT = 'LEFT';
  
  public const BORDER_POSITION_OUTER = 'OUTER';
  
  public const BORDER_POSITION_RIGHT = 'RIGHT';
  
  public const BORDER_POSITION_TOP = 'TOP';
  
  public $borderPosition;
  
  public $fields;
  
  public $objectId;
  protected $tableBorderPropertiesType = TableBorderProperties::class;
  protected $tableBorderPropertiesDataType = '';
  protected $tableRangeType = TableRange::class;
  protected $tableRangeDataType = '';

  
  public function setBorderPosition($borderPosition)
  {
    $this->borderPosition = $borderPosition;
  }
  
  public function getBorderPosition()
  {
    return $this->borderPosition;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setTableBorderProperties(TableBorderProperties $tableBorderProperties)
  {
    $this->tableBorderProperties = $tableBorderProperties;
  }
  
  public function getTableBorderProperties()
  {
    return $this->tableBorderProperties;
  }
  
  public function setTableRange(TableRange $tableRange)
  {
    $this->tableRange = $tableRange;
  }
  
  public function getTableRange()
  {
    return $this->tableRange;
  }
}


class_alias(UpdateTableBorderPropertiesRequest::class, 'Google_Service_Slides_UpdateTableBorderPropertiesRequest');
