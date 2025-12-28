<?php


namespace Google\Service\StreetViewPublish;

class PhotoId extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(PhotoId::class, 'Google_Service_StreetViewPublish_PhotoId');
