<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSStructType extends \Google\Model
{
  protected $fieldsType = XPSDataType::class;
  protected $fieldsDataType = 'map';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(XPSStructType::class, 'Google_Service_CloudNaturalLanguage_XPSStructType');
