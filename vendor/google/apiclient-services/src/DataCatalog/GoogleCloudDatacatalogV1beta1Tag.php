<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1Tag extends \Google\Model
{
  public $column;
  protected $fieldsType = GoogleCloudDatacatalogV1beta1TagField::class;
  protected $fieldsDataType = 'map';
  public $name;
  public $template;
  public $templateDisplayName;

  public function setColumn($column)
  {
    $this->column = $column;
  }
  public function getColumn()
  {
    return $this->column;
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
  public function setTemplate($template)
  {
    $this->template = $template;
  }
  public function getTemplate()
  {
    return $this->template;
  }
  public function setTemplateDisplayName($templateDisplayName)
  {
    $this->templateDisplayName = $templateDisplayName;
  }
  public function getTemplateDisplayName()
  {
    return $this->templateDisplayName;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1Tag::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1Tag');
