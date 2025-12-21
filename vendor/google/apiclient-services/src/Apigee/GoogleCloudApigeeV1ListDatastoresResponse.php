<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDatastoresResponse extends \Google\Collection
{
  protected $collection_key = 'datastores';
  protected $datastoresType = GoogleCloudApigeeV1Datastore::class;
  protected $datastoresDataType = 'array';

  
  public function setDatastores($datastores)
  {
    $this->datastores = $datastores;
  }
  
  public function getDatastores()
  {
    return $this->datastores;
  }
}


class_alias(GoogleCloudApigeeV1ListDatastoresResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDatastoresResponse');
