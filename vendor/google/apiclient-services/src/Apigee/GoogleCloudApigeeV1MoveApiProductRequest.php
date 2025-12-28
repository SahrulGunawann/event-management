<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MoveApiProductRequest extends \Google\Model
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


class_alias(GoogleCloudApigeeV1MoveApiProductRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MoveApiProductRequest');
