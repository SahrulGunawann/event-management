<?php


namespace Google\Service\CloudAsset;

class FeedOutputConfig extends \Google\Model
{
  protected $pubsubDestinationType = PubsubDestination::class;
  protected $pubsubDestinationDataType = '';

  
  public function setPubsubDestination(PubsubDestination $pubsubDestination)
  {
    $this->pubsubDestination = $pubsubDestination;
  }
  
  public function getPubsubDestination()
  {
    return $this->pubsubDestination;
  }
}


class_alias(FeedOutputConfig::class, 'Google_Service_CloudAsset_FeedOutputConfig');
