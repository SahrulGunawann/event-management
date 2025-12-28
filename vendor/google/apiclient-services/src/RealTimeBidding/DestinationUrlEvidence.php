<?php


namespace Google\Service\RealTimeBidding;

class DestinationUrlEvidence extends \Google\Model
{
  
  public $destinationUrl;

  
  public function setDestinationUrl($destinationUrl)
  {
    $this->destinationUrl = $destinationUrl;
  }
  
  public function getDestinationUrl()
  {
    return $this->destinationUrl;
  }
}


class_alias(DestinationUrlEvidence::class, 'Google_Service_RealTimeBidding_DestinationUrlEvidence');
