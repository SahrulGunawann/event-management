<?php


namespace Google\Service\Firestore;

class Write extends \Google\Collection
{
  protected $collection_key = 'updateTransforms';
  protected $currentDocumentType = Precondition::class;
  protected $currentDocumentDataType = '';
  
  public $delete;
  protected $transformType = DocumentTransform::class;
  protected $transformDataType = '';
  protected $updateType = Document::class;
  protected $updateDataType = '';
  protected $updateMaskType = DocumentMask::class;
  protected $updateMaskDataType = '';
  protected $updateTransformsType = FieldTransform::class;
  protected $updateTransformsDataType = 'array';

  
  public function setCurrentDocument(Precondition $currentDocument)
  {
    $this->currentDocument = $currentDocument;
  }
  
  public function getCurrentDocument()
  {
    return $this->currentDocument;
  }
  
  public function setDelete($delete)
  {
    $this->delete = $delete;
  }
  
  public function getDelete()
  {
    return $this->delete;
  }
  
  public function setTransform(DocumentTransform $transform)
  {
    $this->transform = $transform;
  }
  
  public function getTransform()
  {
    return $this->transform;
  }
  
  public function setUpdate(Document $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
  
  public function setUpdateMask(DocumentMask $updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setUpdateTransforms($updateTransforms)
  {
    $this->updateTransforms = $updateTransforms;
  }
  
  public function getUpdateTransforms()
  {
    return $this->updateTransforms;
  }
}


class_alias(Write::class, 'Google_Service_Firestore_Write');
