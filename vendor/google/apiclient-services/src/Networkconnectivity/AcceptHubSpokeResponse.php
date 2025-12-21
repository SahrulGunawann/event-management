<?php


namespace Google\Service\Networkconnectivity;

class AcceptHubSpokeResponse extends \Google\Model
{
  protected $spokeType = Spoke::class;
  protected $spokeDataType = '';

  
  public function setSpoke(Spoke $spoke)
  {
    $this->spoke = $spoke;
  }
  
  public function getSpoke()
  {
    return $this->spoke;
  }
}


class_alias(AcceptHubSpokeResponse::class, 'Google_Service_Networkconnectivity_AcceptHubSpokeResponse');
