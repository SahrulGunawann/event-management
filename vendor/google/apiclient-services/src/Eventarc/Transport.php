<?php


namespace Google\Service\Eventarc;

class Transport extends \Google\Model
{
  protected $pubsubType = Pubsub::class;
  protected $pubsubDataType = '';

  
  public function setPubsub(Pubsub $pubsub)
  {
    $this->pubsub = $pubsub;
  }
  
  public function getPubsub()
  {
    return $this->pubsub;
  }
}


class_alias(Transport::class, 'Google_Service_Eventarc_Transport');
