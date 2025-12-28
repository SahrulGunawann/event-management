<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentProvenance extends \Google\Collection
{
  protected $collection_key = 'parents';
  
  public $id;
  protected $parentsType = GoogleCloudDocumentaiV1beta2DocumentProvenanceParent::class;
  protected $parentsDataType = 'array';
  
  public $revision;
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setParents($parents)
  {
    $this->parents = $parents;
  }
  
  public function getParents()
  {
    return $this->parents;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentProvenance::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentProvenance');
