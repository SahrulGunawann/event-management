<?php


namespace Google\Service\Tasks;

class SpaceInfo extends \Google\Model
{
  
  public $space;

  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(SpaceInfo::class, 'Google_Service_Tasks_SpaceInfo');
