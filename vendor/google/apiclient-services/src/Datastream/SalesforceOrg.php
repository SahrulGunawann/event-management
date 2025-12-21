<?php


namespace Google\Service\Datastream;

class SalesforceOrg extends \Google\Collection
{
  protected $collection_key = 'objects';
  protected $objectsType = SalesforceObject::class;
  protected $objectsDataType = 'array';

  
  public function setObjects($objects)
  {
    $this->objects = $objects;
  }
  
  public function getObjects()
  {
    return $this->objects;
  }
}


class_alias(SalesforceOrg::class, 'Google_Service_Datastream_SalesforceOrg');
