<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentProvenanceParent extends \Google\Model
{
  
  public $id;
  
  public $index;
  
  public $revision;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentProvenanceParent::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentProvenanceParent');
