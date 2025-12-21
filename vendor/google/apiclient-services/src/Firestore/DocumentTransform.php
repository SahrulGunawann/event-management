<?php


namespace Google\Service\Firestore;

class DocumentTransform extends \Google\Collection
{
  protected $collection_key = 'fieldTransforms';
  
  public $document;
  protected $fieldTransformsType = FieldTransform::class;
  protected $fieldTransformsDataType = 'array';

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setFieldTransforms($fieldTransforms)
  {
    $this->fieldTransforms = $fieldTransforms;
  }
  
  public function getFieldTransforms()
  {
    return $this->fieldTransforms;
  }
}


class_alias(DocumentTransform::class, 'Google_Service_Firestore_DocumentTransform');
