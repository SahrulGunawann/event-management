<?php


namespace Google\Service\YouTube;

class VideoMonetizationDetails extends \Google\Model
{
  protected $accessType = AccessPolicy::class;
  protected $accessDataType = '';

  
  public function setAccess(AccessPolicy $access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
}


class_alias(VideoMonetizationDetails::class, 'Google_Service_YouTube_VideoMonetizationDetails');
