<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1TagTemplateField extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $isRequired;
  
  public $name;
  
  public $order;
  protected $typeType = GoogleCloudDatacatalogV1FieldType::class;
  protected $typeDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsRequired($isRequired)
  {
    $this->isRequired = $isRequired;
  }
  
  public function getIsRequired()
  {
    return $this->isRequired;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
  
  public function setType(GoogleCloudDatacatalogV1FieldType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1TagTemplateField::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1TagTemplateField');
