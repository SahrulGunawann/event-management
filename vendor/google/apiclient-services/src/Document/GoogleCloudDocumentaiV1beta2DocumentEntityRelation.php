<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentEntityRelation extends \Google\Model
{
  
  public $objectId;
  
  public $relation;
  
  public $subjectId;

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setRelation($relation)
  {
    $this->relation = $relation;
  }
  
  public function getRelation()
  {
    return $this->relation;
  }
  
  public function setSubjectId($subjectId)
  {
    $this->subjectId = $subjectId;
  }
  
  public function getSubjectId()
  {
    return $this->subjectId;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentEntityRelation::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentEntityRelation');
