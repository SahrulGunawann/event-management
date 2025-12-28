<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SchemaVersion extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $schemaType = GoogleCloudDocumentaiV1DocumentSchema::class;
  protected $schemaDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchema(GoogleCloudDocumentaiV1DocumentSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(GoogleCloudDocumentaiV1SchemaVersion::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SchemaVersion');
