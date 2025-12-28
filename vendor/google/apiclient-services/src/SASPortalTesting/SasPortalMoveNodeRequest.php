<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMoveNodeRequest extends \Google\Model
{
  
  public $destination;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
}


class_alias(SasPortalMoveNodeRequest::class, 'Google_Service_SASPortalTesting_SasPortalMoveNodeRequest');
