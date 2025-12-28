<?php


namespace Google\Service\RealTimeBidding;

class RemoveTargetedPublishersRequest extends \Google\Collection
{
  protected $collection_key = 'publisherIds';
  
  public $publisherIds;

  
  public function setPublisherIds($publisherIds)
  {
    $this->publisherIds = $publisherIds;
  }
  
  public function getPublisherIds()
  {
    return $this->publisherIds;
  }
}


class_alias(RemoveTargetedPublishersRequest::class, 'Google_Service_RealTimeBidding_RemoveTargetedPublishersRequest');
