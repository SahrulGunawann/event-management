<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FilterSpecs extends \Google\Collection
{
  protected $collection_key = 'dataStores';
  
  public $dataStores;
  
  public $filter;

  
  public function setDataStores($dataStores)
  {
    $this->dataStores = $dataStores;
  }
  
  public function getDataStores()
  {
    return $this->dataStores;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(GoogleCloudDialogflowCxV3FilterSpecs::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FilterSpecs');
