<?php


namespace Google\Service\Sheets;

class PivotGroupValueMetadata extends \Google\Model
{
  
  public $collapsed;
  protected $valueType = ExtendedValue::class;
  protected $valueDataType = '';

  
  public function setCollapsed($collapsed)
  {
    $this->collapsed = $collapsed;
  }
  
  public function getCollapsed()
  {
    return $this->collapsed;
  }
  
  public function setValue(ExtendedValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(PivotGroupValueMetadata::class, 'Google_Service_Sheets_PivotGroupValueMetadata');
