<?php


namespace Google\Service\CloudNaturalLanguage;

class AnalyzeEntitySentimentResponse extends \Google\Collection
{
  protected $collection_key = 'entities';
  protected $entitiesType = Entity::class;
  protected $entitiesDataType = 'array';
  
  public $language;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
}


class_alias(AnalyzeEntitySentimentResponse::class, 'Google_Service_CloudNaturalLanguage_AnalyzeEntitySentimentResponse');
