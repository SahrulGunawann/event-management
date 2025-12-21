<?php


namespace Google\Service\Bigquery;

class DatasetListDatasets extends \Google\Model
{
  protected $datasetReferenceType = DatasetReference::class;
  protected $datasetReferenceDataType = '';
  protected $externalDatasetReferenceType = ExternalDatasetReference::class;
  protected $externalDatasetReferenceDataType = '';
  
  public $friendlyName;
  
  public $id;
  
  public $kind;
  
  public $labels;
  
  public $location;

  
  public function setDatasetReference(DatasetReference $datasetReference)
  {
    $this->datasetReference = $datasetReference;
  }
  
  public function getDatasetReference()
  {
    return $this->datasetReference;
  }
  
  public function setExternalDatasetReference(ExternalDatasetReference $externalDatasetReference)
  {
    $this->externalDatasetReference = $externalDatasetReference;
  }
  
  public function getExternalDatasetReference()
  {
    return $this->externalDatasetReference;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(DatasetListDatasets::class, 'Google_Service_Bigquery_DatasetListDatasets');
