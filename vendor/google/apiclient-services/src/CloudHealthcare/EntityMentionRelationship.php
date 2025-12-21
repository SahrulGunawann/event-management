<?php


namespace Google\Service\CloudHealthcare;

class EntityMentionRelationship extends \Google\Model
{
  
  public $confidence;
  
  public $objectId;
  
  public $subjectId;

  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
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


class_alias(EntityMentionRelationship::class, 'Google_Service_CloudHealthcare_EntityMentionRelationship');
