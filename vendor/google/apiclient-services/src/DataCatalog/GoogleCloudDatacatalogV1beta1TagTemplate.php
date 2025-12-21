<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1TagTemplate extends \Google\Model
{
  public $displayName;
  protected $fieldsType = GoogleCloudDatacatalogV1beta1TagTemplateField::class;
  protected $fieldsDataType = 'map';
  public $name;

  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1TagTemplate::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1TagTemplate');
