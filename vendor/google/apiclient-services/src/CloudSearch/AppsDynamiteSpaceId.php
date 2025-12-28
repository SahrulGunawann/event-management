<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSpaceId extends \Google\Model
{
  
  public $spaceId;

  
  public function setSpaceId($spaceId)
  {
    $this->spaceId = $spaceId;
  }
  
  public function getSpaceId()
  {
    return $this->spaceId;
  }
}


class_alias(AppsDynamiteSpaceId::class, 'Google_Service_CloudSearch_AppsDynamiteSpaceId');
