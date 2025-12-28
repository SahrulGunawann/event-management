<?php


namespace Google\Service\YouTube;

class AbuseReport extends \Google\Collection
{
  protected $collection_key = 'relatedEntities';
  protected $abuseTypesType = AbuseType::class;
  protected $abuseTypesDataType = 'array';
  
  public $description;
  protected $relatedEntitiesType = RelatedEntity::class;
  protected $relatedEntitiesDataType = 'array';
  protected $subjectType = Entity::class;
  protected $subjectDataType = '';

  
  public function setAbuseTypes($abuseTypes)
  {
    $this->abuseTypes = $abuseTypes;
  }
  
  public function getAbuseTypes()
  {
    return $this->abuseTypes;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setRelatedEntities($relatedEntities)
  {
    $this->relatedEntities = $relatedEntities;
  }
  
  public function getRelatedEntities()
  {
    return $this->relatedEntities;
  }
  
  public function setSubject(Entity $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(AbuseReport::class, 'Google_Service_YouTube_AbuseReport');
