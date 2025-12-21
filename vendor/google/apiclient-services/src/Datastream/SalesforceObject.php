<?php


namespace Google\Service\Datastream;

class SalesforceObject extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = SalesforceField::class;
  protected $fieldsDataType = 'array';
  
  public $objectName;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setObjectName($objectName)
  {
    $this->objectName = $objectName;
  }
  
  public function getObjectName()
  {
    return $this->objectName;
  }
}


class_alias(SalesforceObject::class, 'Google_Service_Datastream_SalesforceObject');
