<?php


namespace Google\Service\Slides;

class RerouteLineRequest extends \Google\Model
{
  
  public $objectId;

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(RerouteLineRequest::class, 'Google_Service_Slides_RerouteLineRequest');
