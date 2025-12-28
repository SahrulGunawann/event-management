<?php


namespace Google\Service\Sheets;

class UpdateSheetPropertiesRequest extends \Google\Model
{
  
  public $fields;
  protected $propertiesType = SheetProperties::class;
  protected $propertiesDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setProperties(SheetProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(UpdateSheetPropertiesRequest::class, 'Google_Service_Sheets_UpdateSheetPropertiesRequest');
