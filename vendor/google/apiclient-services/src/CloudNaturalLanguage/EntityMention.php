<?php


namespace Google\Service\CloudNaturalLanguage;

class EntityMention extends \Google\Model
{
  
  public const TYPE_TYPE_UNKNOWN = 'TYPE_UNKNOWN';
  
  public const TYPE_PROPER = 'PROPER';
  
  public const TYPE_COMMON = 'COMMON';
  
  public $probability;
  protected $sentimentType = Sentiment::class;
  protected $sentimentDataType = '';
  protected $textType = TextSpan::class;
  protected $textDataType = '';
  
  public $type;

  
  public function setProbability($probability)
  {
    $this->probability = $probability;
  }
  
  public function getProbability()
  {
    return $this->probability;
  }
  
  public function setSentiment(Sentiment $sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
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


class_alias(EntityMention::class, 'Google_Service_CloudNaturalLanguage_EntityMention');
