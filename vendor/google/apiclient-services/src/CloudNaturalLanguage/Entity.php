<?php


namespace Google\Service\CloudNaturalLanguage;

class Entity extends \Google\Collection
{
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_PERSON = 'PERSON';
  
  public const TYPE_LOCATION = 'LOCATION';
  
  public const TYPE_ORGANIZATION = 'ORGANIZATION';
  
  public const TYPE_EVENT = 'EVENT';
  
  public const TYPE_WORK_OF_ART = 'WORK_OF_ART';
  
  public const TYPE_CONSUMER_GOOD = 'CONSUMER_GOOD';
  
  public const TYPE_OTHER = 'OTHER';
  
  public const TYPE_PHONE_NUMBER = 'PHONE_NUMBER';
  
  public const TYPE_ADDRESS = 'ADDRESS';
  
  public const TYPE_DATE = 'DATE';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_PRICE = 'PRICE';
  protected $collection_key = 'mentions';
  protected $mentionsType = EntityMention::class;
  protected $mentionsDataType = 'array';
  
  public $metadata;
  
  public $name;
  protected $sentimentType = Sentiment::class;
  protected $sentimentDataType = '';
  
  public $type;

  
  public function setMentions($mentions)
  {
    $this->mentions = $mentions;
  }
  
  public function getMentions()
  {
    return $this->mentions;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSentiment(Sentiment $sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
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


class_alias(Entity::class, 'Google_Service_CloudNaturalLanguage_Entity');
