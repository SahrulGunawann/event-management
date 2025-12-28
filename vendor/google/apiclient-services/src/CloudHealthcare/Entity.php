<?php


namespace Google\Service\CloudHealthcare;

class Entity extends \Google\Collection
{
  protected $collection_key = 'vocabularyCodes';
  
  public $entityId;
  
  public $preferredTerm;
  
  public $vocabularyCodes;

  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setPreferredTerm($preferredTerm)
  {
    $this->preferredTerm = $preferredTerm;
  }
  
  public function getPreferredTerm()
  {
    return $this->preferredTerm;
  }
  
  public function setVocabularyCodes($vocabularyCodes)
  {
    $this->vocabularyCodes = $vocabularyCodes;
  }
  
  public function getVocabularyCodes()
  {
    return $this->vocabularyCodes;
  }
}


class_alias(Entity::class, 'Google_Service_CloudHealthcare_Entity');
