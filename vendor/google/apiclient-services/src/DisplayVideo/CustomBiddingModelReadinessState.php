<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingModelReadinessState extends \Google\Model
{
  
  public $advertiserId;
  
  public $readinessState;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setReadinessState($readinessState)
  {
    $this->readinessState = $readinessState;
  }
  
  public function getReadinessState()
  {
    return $this->readinessState;
  }
}


class_alias(CustomBiddingModelReadinessState::class, 'Google_Service_DisplayVideo_CustomBiddingModelReadinessState');
