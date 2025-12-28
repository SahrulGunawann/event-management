<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentProvenance extends \Google\Collection
{
  
  public const TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const TYPE_ADD = 'ADD';
  
  public const TYPE_REMOVE = 'REMOVE';
  
  public const TYPE_UPDATE = 'UPDATE';
  
  public const TYPE_REPLACE = 'REPLACE';
  
  public const TYPE_EVAL_REQUESTED = 'EVAL_REQUESTED';
  
  public const TYPE_EVAL_APPROVED = 'EVAL_APPROVED';
  
  public const TYPE_EVAL_SKIPPED = 'EVAL_SKIPPED';
  protected $collection_key = 'parents';
  
  public $id;
  protected $parentsType = GoogleCloudDocumentaiV1DocumentProvenanceParent::class;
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


class_alias(GoogleCloudDocumentaiV1DocumentProvenance::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentProvenance');
