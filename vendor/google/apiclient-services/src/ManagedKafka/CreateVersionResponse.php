<?php


namespace Google\Service\ManagedKafka;

class CreateVersionResponse extends \Google\Model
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


class_alias(CreateVersionResponse::class, 'Google_Service_ManagedKafka_CreateVersionResponse');
