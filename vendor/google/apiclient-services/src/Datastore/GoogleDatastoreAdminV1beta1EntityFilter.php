<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1beta1EntityFilter extends \Google\Collection
{
  protected $collection_key = 'namespaceIds';
  
  public $kinds;
  
  public $namespaceIds;

  
  public function setKinds($kinds)
  {
    $this->kinds = $kinds;
  }
  
  public function getKinds()
  {
    return $this->kinds;
  }
  
  public function setNamespaceIds($namespaceIds)
  {
    $this->namespaceIds = $namespaceIds;
  }
  
  public function getNamespaceIds()
  {
    return $this->namespaceIds;
  }
}


class_alias(GoogleDatastoreAdminV1beta1EntityFilter::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1beta1EntityFilter');
