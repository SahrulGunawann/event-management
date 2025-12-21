<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1ImportEntitiesRequest extends \Google\Model
{
  protected $entityFilterType = GoogleDatastoreAdminV1EntityFilter::class;
  protected $entityFilterDataType = '';
  
  public $inputUrl;
  
  public $labels;

  
  public function setEntityFilter(GoogleDatastoreAdminV1EntityFilter $entityFilter)
  {
    $this->entityFilter = $entityFilter;
  }
  
  public function getEntityFilter()
  {
    return $this->entityFilter;
  }
  
  public function setInputUrl($inputUrl)
  {
    $this->inputUrl = $inputUrl;
  }
  
  public function getInputUrl()
  {
    return $this->inputUrl;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(GoogleDatastoreAdminV1ImportEntitiesRequest::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1ImportEntitiesRequest');
