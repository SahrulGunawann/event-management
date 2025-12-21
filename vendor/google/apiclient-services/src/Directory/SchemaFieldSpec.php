<?php


namespace Google\Service\Directory;

class SchemaFieldSpec extends \Google\Model
{
  
  public $displayName;
  
  public $etag;
  
  public $fieldId;
  
  public $fieldName;
  
  public $fieldType;
  
  public $indexed;
  
  public $kind;
  
  public $multiValued;
  protected $numericIndexingSpecType = SchemaFieldSpecNumericIndexingSpec::class;
  protected $numericIndexingSpecDataType = '';
  
  public $readAccessType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setFieldType($fieldType)
  {
    $this->fieldType = $fieldType;
  }
  
  public function getFieldType()
  {
    return $this->fieldType;
  }
  
  public function setIndexed($indexed)
  {
    $this->indexed = $indexed;
  }
  
  public function getIndexed()
  {
    return $this->indexed;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMultiValued($multiValued)
  {
    $this->multiValued = $multiValued;
  }
  
  public function getMultiValued()
  {
    return $this->multiValued;
  }
  
  public function setNumericIndexingSpec(SchemaFieldSpecNumericIndexingSpec $numericIndexingSpec)
  {
    $this->numericIndexingSpec = $numericIndexingSpec;
  }
  
  public function getNumericIndexingSpec()
  {
    return $this->numericIndexingSpec;
  }
  
  public function setReadAccessType($readAccessType)
  {
    $this->readAccessType = $readAccessType;
  }
  
  public function getReadAccessType()
  {
    return $this->readAccessType;
  }
}


class_alias(SchemaFieldSpec::class, 'Google_Service_Directory_SchemaFieldSpec');
