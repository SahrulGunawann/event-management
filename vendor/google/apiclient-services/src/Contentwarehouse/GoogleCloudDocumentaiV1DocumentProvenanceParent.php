<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentProvenanceParent extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentProvenanceParent::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentProvenanceParent');
