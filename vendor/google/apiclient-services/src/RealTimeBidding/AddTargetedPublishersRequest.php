<?php


namespace Google\Service\RealTimeBidding;

class AddTargetedPublishersRequest extends \Google\Collection
{
  
  public const TARGETING_MODE_TARGETING_MODE_UNSPECIFIED = 'TARGETING_MODE_UNSPECIFIED';
  
  public const TARGETING_MODE_INCLUSIVE = 'INCLUSIVE';
  
  public const TARGETING_MODE_EXCLUSIVE = 'EXCLUSIVE';
  protected $collection_key = 'publisherIds';
  
  public $publisherIds;
  
  public $targetingMode;

  
  public function setPublisherIds($publisherIds)
  {
    $this->publisherIds = $publisherIds;
  }
  
  public function getPublisherIds()
  {
    return $this->publisherIds;
  }
  
  public function setTargetingMode($targetingMode)
  {
    $this->targetingMode = $targetingMode;
  }
  
  public function getTargetingMode()
  {
    return $this->targetingMode;
  }
}


class_alias(AddTargetedPublishersRequest::class, 'Google_Service_RealTimeBidding_AddTargetedPublishersRequest');
