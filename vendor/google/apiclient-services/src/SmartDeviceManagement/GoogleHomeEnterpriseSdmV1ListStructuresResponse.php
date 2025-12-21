<?php


namespace Google\Service\SmartDeviceManagement;

class GoogleHomeEnterpriseSdmV1ListStructuresResponse extends \Google\Collection
{
  protected $collection_key = 'structures';
  protected $structuresType = GoogleHomeEnterpriseSdmV1Structure::class;
  protected $structuresDataType = 'array';

  
  public function setStructures($structures)
  {
    $this->structures = $structures;
  }
  
  public function getStructures()
  {
    return $this->structures;
  }
}


class_alias(GoogleHomeEnterpriseSdmV1ListStructuresResponse::class, 'Google_Service_SmartDeviceManagement_GoogleHomeEnterpriseSdmV1ListStructuresResponse');
