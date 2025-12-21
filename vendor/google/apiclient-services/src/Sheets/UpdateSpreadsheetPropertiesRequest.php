<?php


namespace Google\Service\Sheets;

class UpdateSpreadsheetPropertiesRequest extends \Google\Model
{
  
  public $fields;
  protected $propertiesType = SpreadsheetProperties::class;
  protected $propertiesDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setProperties(SpreadsheetProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(UpdateSpreadsheetPropertiesRequest::class, 'Google_Service_Sheets_UpdateSpreadsheetPropertiesRequest');
