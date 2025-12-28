<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1Entity extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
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
  
  public $displayName;
  
  public $metadata;
  
  public $salience;
  protected $sentimentType = GoogleCloudContactcenterinsightsV1alpha1SentimentData::class;
  protected $sentimentDataType = '';
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSalience($salience)
  {
    $this->salience = $salience;
  }
  
  public function getSalience()
  {
    return $this->salience;
  }
  
  public function setSentiment(GoogleCloudContactcenterinsightsV1alpha1SentimentData $sentiment)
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1Entity::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1Entity');
