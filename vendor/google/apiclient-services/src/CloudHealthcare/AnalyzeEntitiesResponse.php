<?php


namespace Google\Service\CloudHealthcare;

class AnalyzeEntitiesResponse extends \Google\Collection
{
  protected $collection_key = 'relationships';
  protected $entitiesType = Entity::class;
  protected $entitiesDataType = 'array';
  protected $entityMentionsType = EntityMention::class;
  protected $entityMentionsDataType = 'array';
  
  public $fhirBundle;
  protected $relationshipsType = EntityMentionRelationship::class;
  protected $relationshipsDataType = 'array';

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setEntityMentions($entityMentions)
  {
    $this->entityMentions = $entityMentions;
  }
  
  public function getEntityMentions()
  {
    return $this->entityMentions;
  }
  
  public function setFhirBundle($fhirBundle)
  {
    $this->fhirBundle = $fhirBundle;
  }
  
  public function getFhirBundle()
  {
    return $this->fhirBundle;
  }
  
  public function setRelationships($relationships)
  {
    $this->relationships = $relationships;
  }
  
  public function getRelationships()
  {
    return $this->relationships;
  }
}


class_alias(AnalyzeEntitiesResponse::class, 'Google_Service_CloudHealthcare_AnalyzeEntitiesResponse');
