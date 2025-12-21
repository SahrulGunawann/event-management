<?php


namespace Google\Service\CloudHealthcare;

class EntityMention extends \Google\Collection
{
  protected $collection_key = 'linkedEntities';
  protected $certaintyAssessmentType = Feature::class;
  protected $certaintyAssessmentDataType = '';
  
  public $confidence;
  protected $linkedEntitiesType = LinkedEntity::class;
  protected $linkedEntitiesDataType = 'array';
  
  public $mentionId;
  protected $subjectType = Feature::class;
  protected $subjectDataType = '';
  protected $temporalAssessmentType = Feature::class;
  protected $temporalAssessmentDataType = '';
  protected $textType = TextSpan::class;
  protected $textDataType = '';
  
  public $type;

  
  public function setCertaintyAssessment(Feature $certaintyAssessment)
  {
    $this->certaintyAssessment = $certaintyAssessment;
  }
  
  public function getCertaintyAssessment()
  {
    return $this->certaintyAssessment;
  }
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setLinkedEntities($linkedEntities)
  {
    $this->linkedEntities = $linkedEntities;
  }
  
  public function getLinkedEntities()
  {
    return $this->linkedEntities;
  }
  
  public function setMentionId($mentionId)
  {
    $this->mentionId = $mentionId;
  }
  
  public function getMentionId()
  {
    return $this->mentionId;
  }
  
  public function setSubject(Feature $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setTemporalAssessment(Feature $temporalAssessment)
  {
    $this->temporalAssessment = $temporalAssessment;
  }
  
  public function getTemporalAssessment()
  {
    return $this->temporalAssessment;
  }
  
  public function setText(TextSpan $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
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


class_alias(EntityMention::class, 'Google_Service_CloudHealthcare_EntityMention');
