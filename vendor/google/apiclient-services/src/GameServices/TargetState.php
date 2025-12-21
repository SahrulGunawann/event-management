<?php


namespace Google\Service\GameServices;

class TargetState extends \Google\Collection
{
  protected $collection_key = 'details';
  protected $detailsType = TargetDetails::class;
  protected $detailsDataType = 'array';

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(TargetState::class, 'Google_Service_GameServices_TargetState');
