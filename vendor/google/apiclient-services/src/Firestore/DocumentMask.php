<?php


namespace Google\Service\Firestore;

class DocumentMask extends \Google\Collection
{
  protected $collection_key = 'fieldPaths';
  
  public $fieldPaths;

  
  public function setFieldPaths($fieldPaths)
  {
    $this->fieldPaths = $fieldPaths;
  }
  
  public function getFieldPaths()
  {
    return $this->fieldPaths;
  }
}


class_alias(DocumentMask::class, 'Google_Service_Firestore_DocumentMask');
