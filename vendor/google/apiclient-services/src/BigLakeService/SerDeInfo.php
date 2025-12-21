<?php


namespace Google\Service\BigLakeService;

class SerDeInfo extends \Google\Model
{
  
  public $serializationLib;

  
  public function setSerializationLib($serializationLib)
  {
    $this->serializationLib = $serializationLib;
  }
  
  public function getSerializationLib()
  {
    return $this->serializationLib;
  }
}


class_alias(SerDeInfo::class, 'Google_Service_BigLakeService_SerDeInfo');
