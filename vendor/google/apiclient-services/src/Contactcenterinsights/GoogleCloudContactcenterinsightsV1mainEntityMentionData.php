<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainEntityMentionData extends \Google\Model
{
  
  public const TYPE_MENTION_TYPE_UNSPECIFIED = 'MENTION_TYPE_UNSPECIFIED';
  
  public const TYPE_PROPER = 'PROPER';
  
  public const TYPE_COMMON = 'COMMON';
  
  public $entityUniqueId;
  protected $sentimentType = GoogleCloudContactcenterinsightsV1mainSentimentData::class;
  protected $sentimentDataType = '';
  
  public $type;

  
  public function setEntityUniqueId($entityUniqueId)
  {
    $this->entityUniqueId = $entityUniqueId;
  }
  
  public function getEntityUniqueId()
  {
    return $this->entityUniqueId;
  }
  
  public function setSentiment(GoogleCloudContactcenterinsightsV1mainSentimentData $sentiment)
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


class_alias(GoogleCloudContactcenterinsightsV1mainEntityMentionData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainEntityMentionData');
