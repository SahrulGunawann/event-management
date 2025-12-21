<?php


namespace Google\Service\Sheets;

class AddSheetRequest extends \Google\Model
{
  protected $propertiesType = SheetProperties::class;
  protected $propertiesDataType = '';

  
  public function setProperties(SheetProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(AddSheetRequest::class, 'Google_Service_Sheets_AddSheetRequest');
